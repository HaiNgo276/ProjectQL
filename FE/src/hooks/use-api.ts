import type { IApiMessage, IApiOk, IPaginate } from "@/interfaces/base.interface"
import { baseService } from "@/services/base.service"
import { useMutation, useQuery } from "@tanstack/react-query"
import { buildUrlWithQueryString } from "@/utils/helper"
import { AxiosError } from "axios"
import { toast } from "sonner"
import { useQueryClient } from "@tanstack/react-query"

const useApi = () => {

    const queryClient = useQueryClient()

    const usePaginate = <T>(endpoint: string, queryParams?: Record<string, string>, options?: { enabled?: boolean }) => {
        const fullUrl = buildUrlWithQueryString(endpoint, queryParams)
        return useQuery<IApiOk<T[] | IPaginate<T>>, AxiosError<IApiMessage>>({
            queryKey: [endpoint, queryParams],
            queryFn: () => baseService.paginate<T>(fullUrl),
            enabled: options?.enabled ?? true
        })
    }

    const useShow = <T>(endpoint: string, id: number, options?: { enabled?: boolean }) => {
        return useQuery<IApiOk<T>, AxiosError<IApiMessage>>({
            queryKey: [endpoint, id],
            queryFn: () => baseService.show<T>(endpoint, id),
            enabled: options?.enabled ?? true
        })
    }

    const useCreate = <T, P>(endpoint: string) => {
        return useMutation<IApiOk<T>, AxiosError<IApiMessage>, P>({
            mutationFn: (payload: P) => baseService.create<T, P>(endpoint, payload),
            onSuccess: () => {
                queryClient.invalidateQueries({queryKey: [endpoint], exact: true})
            },
            onError: (error) => {
                toast.error(`Lỗi khi tạo bản ghi: ${error.response?.data.message}`)
            }
        })
    }

    const useUpdate = <T, P>(endpoint: string) => {
        return useMutation<IApiOk<T>, AxiosError<IApiMessage>, { payload: P, id: number }>({
            mutationFn: ({payload, id}) => baseService.update<T, P>(endpoint, payload, id),
            onSuccess: () => {
                queryClient.invalidateQueries({queryKey: [endpoint], exact: true})
            },
            onError: (error) => {
                toast.error(`Lỗi khi cập nhật bản ghi: ${error.response?.data.message}`)
            }
        })
    }

    const usePatch = <T, P>(endpoint: string) => {
        return useMutation<IApiOk<T>, AxiosError<IApiMessage>, { payload: P, id: number }>({
            mutationFn: ({payload, id}) => baseService.patch<T, P>(endpoint, payload, id),
            onSuccess: () => {
                queryClient.invalidateQueries({queryKey: [endpoint], exact: true})
            },
            onError: (error) => {
                toast.error(`Lỗi khi cập nhật bản ghi: ${error.response?.data.message}`)
            }
        })
    }

    const useUpdatePost = <T, P>(endpoint: string) => {
        return useMutation<IApiOk<T>, AxiosError<IApiMessage>, { payload: P, id: number }>({
            mutationFn: ({payload, id}) => baseService.updatePost<T, P>(endpoint, payload, id),
            onSuccess: () => {
                queryClient.invalidateQueries({queryKey: [endpoint], exact: true})
            },
            onError: (error) => {
                toast.error(`Lỗi khi cập nhật bản ghi: ${error.response?.data.message}`)
            }
        })
    }

    const useDelete = (endpoint: string) => {
        return useMutation<IApiMessage, AxiosError<IApiMessage>, number>({
            mutationFn: (id) => baseService.delete(endpoint, id),
            onSuccess: (response) => {
                queryClient.refetchQueries({queryKey: [endpoint], exact: true})
                toast.success(response.message)
            },
            onError: (error) => {
                console.log(error);
                toast.error(`Lỗi khi tạo bản ghi: ${error.message}`)
            }
        })
    }


    return {
        usePaginate,
        useShow,
        useCreate,
        useUpdate,
        usePatch,
        useUpdatePost,
        useDelete

    }
}

export default useApi