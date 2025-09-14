import type { IAlbum, TStringOrNull } from "./base.interface"
import type { IUser } from "./user.interface"

export interface IPostCatalogue {
    id: number,
    canonical: string,
    description: TStringOrNull,
    content: TStringOrNull,
    metaTitle: TStringOrNull,
    metaKeyword: TStringOrNull,
    metaDescription: TStringOrNull,
    schema: TStringOrNull,
    iframe: TStringOrNull,
    postCatalogueId: number,
    postCatalogue: IPostCatalogue,
    postCatalogues: number[],
    image: TStringOrNull,
    icon: TStringOrNull,
    album: IAlbum[] | null,
    extraAlbum: IAlbum[] | null,
    publish: number,
    creator: IUser,
    order: number,
    createdAt: string,
    updatedAt: string
}   

export interface IPostCatalogue {
    id: number,
    name: string,
    canonical: string,
    description: TStringOrNull,
    content: TStringOrNull,
    metaTitle: TStringOrNull,
    metaKeyword: TStringOrNull,
    metaDescription: TStringOrNull,
    schema: TStringOrNull,
    iframe: TStringOrNull,
    parentId: number,
    lft: number,
    rgt: number,
    level: number,
    image: TStringOrNull,
    icon: TStringOrNull,
    album: IAlbum[] | null,
    extraAlbum: IAlbum[] | null,
    publish: number,
    creator: IUser,
    order: number,
    createdAt: string,
    updatedAt: string
}   
