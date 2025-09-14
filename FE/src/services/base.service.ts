import { privateApi } from "@/config/axios";
import type { IApiMessage, IApiOk, IPaginate } from "@/interfaces/base.interface";

export const baseService = {
    paginate: async <T>(endpoint: string): Promise<IApiOk<T[] | IPaginate<T>>> => {
        const response = await privateApi.get(`${endpoint}`)
        if('data' in response.data){
            return response.data as unknown as IApiOk<T[] | IPaginate<T>>
        }
        throw response
    },

    show: async <T>(endpoint: string, id: number): Promise<IApiOk<T>> => {
        const response = await privateApi.get(`${endpoint}/${id}`)
        if('data' in response.data){
            return response.data as unknown as IApiOk<T>
        }
        throw response
    },

    create: async <T, P>(endpoint: string, payload: P): Promise<IApiOk<T>> => {
        const response = await privateApi.post(`${endpoint}`, payload)
        if('data' in response.data){
            return response.data as unknown as IApiOk<T>
        }
        throw response
    },

    update: async <T, P>(endpoint: string, payload: P, id: number): Promise<IApiOk<T>> => {
        const response = await privateApi.put(`${endpoint}/${id}`, payload)
        if('data' in response.data){
            return response.data as unknown as IApiOk<T>
        }
        throw response
    },

    patch: async <T, P>(endpoint: string, payload: P, id: number): Promise<IApiOk<T>> => {
        const response = await privateApi.patch(`${endpoint}/${id}`, payload)
        if('data' in response.data){
            return response.data as unknown as IApiOk<T>
        }
        throw response
    },

    updatePost: async <T, P>(endpoint: string, payload: P, id: number): Promise<IApiOk<T>> => {
        const response = await privateApi.post(`${endpoint}/${id}`, payload)
        if('data' in response.data){
            return response.data as unknown as IApiOk<T>
        }
        throw response
    },

    delete: async (endpoint: string, id: number): Promise<IApiMessage> => {
        const response = await privateApi.delete(`${endpoint}/${id}`)
        return response.data as unknown as IApiMessage

    },
}