import { useMutation } from "@tanstack/react-query";
import type { IUnprocessableContent, IApiOk, IApiErrorAndMessage, IApiMessage } from "@/interfaces/base.interface";
import type { IAuthResponse } from "@/interfaces/auth.interface";
import type { TAuthRequest } from "@/components/login-form";
import { authService } from "@/services/auth/auth.service";
import { isSuccessResponse, handleApiError} from "@/utils/helper";
import { toast } from "sonner";
import {  useNavigate } from "react-router-dom";
import { AxiosError } from "axios";
import { useAppDispatch, useAppSelector } from "@/stores";
import { setAuth } from "@/stores/slices/auth.slice";
import { logout as storeLogout } from "@/stores/slices/auth.slice";
const useAuth = () => {
    const navigate = useNavigate()
    const dispatch = useAppDispatch()
    const authenticate = useMutation<IApiOk<IAuthResponse>, AxiosError<IApiErrorAndMessage<IUnprocessableContent<TAuthRequest>>>, TAuthRequest>({
        mutationFn: authService.login,
        onSuccess: (response) => {
            if(isSuccessResponse(response)){
                toast.success('Đăng nhập thành công')
                dispatch(setAuth(response.data))
                navigate('/dashboard', {replace: true})
            }
        },
        onError: (error) => {
            handleApiError(error)
        }
    })

    const logout = useMutation<IApiMessage, AxiosError<IApiMessage>>({
        mutationFn: authService.logout,
        onSuccess: () => {
            dispatch(storeLogout())
            navigate('/admin', { replace: true })
        }
    })

    const auth = useAppSelector((state) => state.auth)
    
    return {
        authenticate,
        logout,
        auth
    }
}
export default useAuth