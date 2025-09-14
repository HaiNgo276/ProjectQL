import type { IUser } from "./user.interface"

export interface IAuthResponse {
    accessToken: string,
    tokenType: string,
    expiresAt: number,
    user: IUser
}