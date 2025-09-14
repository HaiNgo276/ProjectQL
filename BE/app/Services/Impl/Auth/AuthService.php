<?php
namespace App\Services\Impl\Auth;
use App\Services\Interfaces\Auth\AuthServiceInterface;
use App\Http\Requests\Auth\AuthRequest;
use App\Enum\Common;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Str;
use App\Repositories\RefreshTokenRepository;
use App\Traits\HasTransaction;
use Illuminate\Support\Facades\Cookie;
use App\Http\Resources\UserResource;
use App\Services\Interfaces\User\UserServiceInterface as UserService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use App\Exceptions\SecurityException;
use App\Http\Resources\User\UserResource as UserUserResource;
use Illuminate\Support\Facades\Log;
use App\Repositories\User\UserRepository;
use Illuminate\Support\Facades\DB;


class AuthService implements AuthServiceInterface{

    use HasTransaction;

    private const ACCESS_TOKEN_TIME_TO_LIVE = 120; //min
    private const REFRESH_TOKEN_TIME_TO_LIVE = 7; //day
    private const REFRESH_TOKEN_COOKIE_NAME = 'hai_ngo_refresh_token';
    private $accessToken;
    private $refreshToken;
    private $refreshTokenModel;
    private $auth;
    private $refreshTokenRepository;
    private $userService;
    private $userRepository;

    public function __construct(RefreshTokenRepository $refreshTokenRepository, 
                                UserService $userService, 
                                UserRepository $userRepository)
    {  
        /**
         * @var \Tymon\JwtAuth\JwtGuard
         */
        $this->auth = auth(Common::API);
        $this->refreshTokenRepository = $refreshTokenRepository;
        $this->userService = $userService;
        $this->userRepository = $userRepository;
    }

    public function signin(AuthRequest $request){
        try {
            return $this->beginTransaction()
                        ->generateAccessToken($request)
                        ->generateRefreshToken()
                        ->commit()
                        ->authResponse();
        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }
    
    private function generateAccessToken(AuthRequest $request) : self{
        $credentials = [
            'email' => $request->string('email'),
            'password' => $request->string('password')
        ];

        $this->auth->setTTL(self::ACCESS_TOKEN_TIME_TO_LIVE);
        $this->auth->claims(['guard' => Common::API]);

        if (!$accessToken = $this->auth->attempt($credentials)) {
            throw new AuthenticationException("Đăng nhập không thành công, email hoặc mật khẩu không chính xác");
        }
        $this->accessToken = $accessToken;
        return $this;
    }

    private function generateRefreshToken() : self {

        $payload = [
            'refresh_token' => Str:: uuid(),
            'expires_at' => now()->addDay(self::REFRESH_TOKEN_TIME_TO_LIVE),
            'user_id' => $this->auth->user()->id
        ];

        $refreshToken = $this->refreshTokenRepository->create($payload);
        if(!$refreshToken){
            throw new AuthenticationException('Đăng nhập không thành công');
        }
        $this->refreshToken = $refreshToken->refresh_token;

        return $this;
    }

    private function authResponse() : array{
        $user = $this->userRepository->findById($this->auth->user()->id, ['user_catalogues.permissions']);
        return [
            'auth'=> [
                'accessToken' => $this->accessToken,
                'tokenType' => 'Bearer',
                'expiresAt' => $this->auth->factory()->getTTL() * 60,
                'user' => new UserUserResource($user),
                
            ],
            'cookie' => Cookie::make(self::REFRESH_TOKEN_COOKIE_NAME, $this->refreshToken, self::REFRESH_TOKEN_TIME_TO_LIVE * 24 * 60, '/', null, false, true, false, 'Lax')
        ];
    }

    public function getMe(){
        return $this->userService->getResource($this->auth->user());
    }

    public function refresh(Request $request)
    {
        try {
            return $this->beginTransaction()
                        ->checkCookieToken($request)
                        ->checkRefreshTokenValid()
                        ->generateNewAccessToken()
                        ->generateRefreshToken()
                        ->commit()
                        ->authResponse();
        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    private function checkCookieToken(Request $request) : self{
        $refreshToken = $request->cookie(self::REFRESH_TOKEN_COOKIE_NAME);

        if(!$refreshToken || empty($refreshToken)){
            throw new BadRequestException("Không tìm thấy Refresh Token hợp lệ trong Cookie");
        }
        if(!$this->refreshTokenModel = $this->refreshTokenRepository->findValidRefreshToken($refreshToken)){
            throw new ModelNotFoundException("Không tìm thấy bản ghi hợp lệ trong Database");
        }
        return $this;
    }

    private function checkRefreshTokenValid() : self{
        if($this->checkRefreshTokenReuse()){
            $this->refreshTokenRepository->revokeAllRefreshTokenByUser($this->refreshTokenModel->user_id);
            $this->commit();
            Log::warning('Context: ', [
                'refreshToken' => $this->refreshTokenModel->refresh_token,
                'user_id' => $this->refreshTokenModel->user_id,
                'ip' => request()->ip(),
                'timestamp' => now()
            ]);
            throw new SecurityException("Phát hiện vấn đề bảo mật liên quan đến Refresh Token đang được sử dụng lại");
        }


        return $this;
    }

    private function checkRefreshTokenReuse(): bool{
        if($this->refreshTokenModel->was_used || $this->refreshTokenModel->is_revoked){
            return true;
        }
        return false;   
    }

    private function generateNewAccessToken() : self{
        $this->refreshTokenModel->update(['was_used' => 1]);
        if(!$user = $this->userService->show($this->refreshTokenModel->user_id)){
            throw new ModelNotFoundException("Không tìm thấy user hợp lệ");
        }
        $this->auth->setTTL(self::ACCESS_TOKEN_TIME_TO_LIVE);
        $this->auth->claims(['guard' => Common::API]);
        $this->accessToken = $this->auth->login($user);

        return $this;
    }
    
    public function logout() : void{
        $this->auth->logout();
    }
}