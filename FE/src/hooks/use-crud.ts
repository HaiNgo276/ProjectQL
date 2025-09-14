import {z} from "zod"
import type { DefaultValues, FieldValues } from "react-hook-form"
import { useNavigate, useParams } from "react-router-dom"
import { useDashboard } from "@/pages/layout/Layout"
import { useLayoutEffect } from "react"
import { useForm } from "react-hook-form"
import useApi from "./use-api"
import { zodResolver } from "@hookform/resolvers/zod"
import { toast } from "sonner"
import { AxiosError } from "axios"
import type { IApiError, IUnprocessableContent } from "@/interfaces/base.interface"
import { isSuccessResponse } from "@/utils/helper"
export interface ICrudConfig<TFormValues> {
    schema: z.ZodSchema<TFormValues>,
    defaultValues: DefaultValues<TFormValues>,
    createTitle: string,
    editTitle: string,
    endpoint: string,
    indexRoute: string,
    mapToRequest: (values: TFormValues) => TFormValues
}

const useCrud = <TFormValues extends FieldValues, TData>(config: ICrudConfig<TFormValues>) => {
    
    const navigate = useNavigate()
    const api = useApi()
    const { setHeading } = useDashboard()
    const { schema, defaultValues, createTitle, editTitle, endpoint, indexRoute, mapToRequest } = config
    const { id } = useParams()
    const modelId = id ? Number(id) : 0
    const isUpdateMode = !!id
    const title = isUpdateMode ? editTitle : createTitle
    const createMutaion = api.useCreate<TData, TFormValues>(endpoint)
    const updateMutation = api.useUpdate<TData, TFormValues>(endpoint)
    const updatePostMutation = api.useUpdatePost<TData, TFormValues>(endpoint)
    const { data: record, isLoading } = api.useShow<TData>(endpoint, modelId, { enabled: modelId !== 0})

    const form = useForm<TFormValues>({
        resolver: zodResolver(schema),
        defaultValues: defaultValues
    }) 

    const handleCrudError = (error: unknown) => {
        console.log(error);
        
        if(error instanceof AxiosError && error.response?.status === 422){

            const errorData = error.response.data as IApiError<IUnprocessableContent<TData>>
            if(errorData && errorData.errors){
                const errorMessages = Object.entries(errorData.errors).map(([field, message]) => {
                    const fieldName = field.charAt(0).toUpperCase() + field.slice(1)
                    return `${fieldName}: ${(message as string[]).join(', ')}`
                })
                toast.error(`Lỗi: ${errorMessages}`)
            }else{
                toast.error('Dữ liệu không đúng định dạng')
            }
        }else{
            toast.error('Có lỗi xảy ra trong quá trình thao tác, hãy thử lại')
        }
    }

    const handleFormCrudSubmit = (payload: TFormValues) => {

        const requestData: TFormValues = mapToRequest(payload)

        if(isUpdateMode){
            if(!(requestData instanceof FormData)){
                updateMutation.mutate({payload: requestData, id: modelId}, {
                    onSuccess: (response) => {
                        if(isSuccessResponse(response)){
                            toast.success("Cập nhật bản ghi thành công")
                            navigate(indexRoute, {replace: true})
                        }else{
                            toast.error('Cập nhật dữ liệu không thành công, hãy thử lại')
                        }
                    },
                    onError: (error) => handleCrudError(error)
                })
                
            }else{
                updatePostMutation.mutate({payload: requestData, id: modelId}, {
                    onSuccess: (response) => {
                        if(isSuccessResponse(response)){
                            toast.success("Cập nhật bản ghi thành công")
                            navigate(indexRoute, {replace: true})
                        }else{
                            toast.error('Cập nhật dữ liệu không thành công, hãy thử lại')
                        }
                    },
                    onError: (error) => handleCrudError(error)
                })
            }

        }else{
            createMutaion.mutate(requestData, {
                onSuccess: (response) => {
                    if(isSuccessResponse(response)){
                        toast.success("Thêm mới bản ghi thành công")
                        navigate(indexRoute, {replace: true})
                    }else{
                        toast.error('Thêm mới dữ liệu không thành công, hãy thử lại')
                    }
                },
                onError: (error) => handleCrudError(error)
            })
        }
    }
    useLayoutEffect(() => {
        setHeading(title)
    }, [setHeading, title])

    return {
        config,
        isUpdateMode,
        form,
        record,
        isLoading,
        handleFormCrudSubmit
    }
}

export default useCrud


