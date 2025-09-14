<?php
namespace App\Repositories;
use App\Models\RefreshToken;
use App\Repositories\BaseRepository;


class RefreshTokenRepository extends BaseRepository{

    protected $model;

    public function __construct(RefreshToken $model)
    {
       $this->model = $model;
       parent::__construct($model);
    }

    public function findValidRefreshToken(string $refreshToken = '') : RefreshToken | null {
        return  $this->model->where('refresh_token', $refreshToken)
                            ->where('expires_at', '>', now())
                            ->where('is_revoked', false)
                            ->first();
    }

    public function revokeAllRefreshTokenByUser(int $userId = 0) : bool{
        return $this->model->where('user_id', $userId)->where('is_revoked', false)->update(['is_revoked' => true]);
    }
}