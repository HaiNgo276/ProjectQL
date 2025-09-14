import type { IApi, IApiOk } from "@/interfaces/base.interface";
import { AxiosError } from "axios"
import { toast } from "sonner"

export const isSuccessResponse = <T, E>(response: IApi<T, E> | undefined): response is IApiOk<T> => {
    return Boolean(response && 'data' in response && response.status == true)
}

export const handleApiError = (error: unknown) => {
    if(error instanceof AxiosError){
        if(error.response){
            const errorResponse = error.response.data
            if(errorResponse.message){
                toast.error(errorResponse.message)
            }else{
                toast.error(`Lỗi ko xác định, mã lỗi: ${error.response.status}`)
            }
        }else if(error.request){
            toast.error('Không nhận được phản hồi từ Server')
        }else{
            toast.error('Lỗi ko xác định khi gửi yêu cầu')
        }
    }else{
        toast.error('Lỗi không xác định')
    }
}

export const buildUrlWithQueryString = (endpoint: string, queryParams?: Record<string, string>): string => {
    const basePath = endpoint
    if(!queryParams) return basePath

    const queryString = new URLSearchParams(queryParams).toString()
    return `${basePath}${queryString ? `?${queryString}` : ''}`

}

export const toSlug = (str: string): string => {
    return str
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, "")
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
            
}