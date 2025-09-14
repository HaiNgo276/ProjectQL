import type { IFilter } from "@/config/constant"

export interface IAlbum {
    path: string, 
    fullPath: string
}

interface IBaseApiResponse {
    status: boolean,
    message: string,
    code: number,
    timestamp: string,
}

export interface IApiOk <T> extends IBaseApiResponse {
    data: T
}

export interface IApiError <E> extends IBaseApiResponse {
    errors: E
}

export interface IApiMessage extends IBaseApiResponse {
    message: string
}

export type IApi<T, E> = IApiOk<T> | IApiError<E> | IApiMessage

export type IApiErrorAndMessage<E> = IApiError<E> | IApiMessage 

export type IUnprocessableContent<T> = {
    [key in keyof T]: string[]
}

export type TColumn = {
    key: string,
    label: string,
    width?: string,
    className?: string
}

export interface IConfigModule<T> {
    endpoint: string,
    createLink: string,
    editLink: string,
    deleteLink: string,
    title: string,
    description: string,
    columns: TColumn[]
    fields: (keyof T)[],
    filters: IFilter[]
}

export type TLink = {
    url: null | string,
    label: string,
    active: boolean
}

export interface IPaginate<T>{
    current_page: number,
    data: T[],
    first_page_url: string,
    from: number,
    last_page: number,
    last_page_url: string,
    links: TLink[],
    next_page_url: null| string,
    path: string,
    per_page: number,
    prev_page_url: string,
    to: number,
    total: number
}

export type TStringOrNull = string | null