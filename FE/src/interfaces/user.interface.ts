import type { IAlbum } from "./base.interface"

export interface IUser {
    id: number,
    name: string,
    email: string,
    publish: number,
    image: string,
    createdAt: string,
    album: IAlbum[],
    permissions: string[],
    userCatalogues: number[]
}

export interface IUserCatalogue{
    id: number,
    name: string,
    description: string,
    canonical: string,
    publish: number,
    usersCount: number,
    createdAt: string,
    users: IUser[]
}

export interface IPermission {
    id: number,
    name: string,
    publish: number,
    title: string,
    module: string,
    description: string,
    value: number,
    createdAt: string
}