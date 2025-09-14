import {createSlice} from "@reduxjs/toolkit"
import type { PayloadAction } from "@reduxjs/toolkit"
import type { IUser } from "@/interfaces/user.interface"
import type { IAuthResponse } from "@/interfaces/auth.interface"

interface IAuthState {
    accessToken: string | null,
    expiresAt:  number | null,
    isAuthenticated: boolean,
    user: IUser | null,
    isInit: boolean
}

const initialState: IAuthState = {
    accessToken: null,
    expiresAt: null,
    isAuthenticated: false,
    user: null,
    isInit: false
}

const authSlice = createSlice({
    name: 'auth',
    initialState,
    reducers: {
        setAuth: (state, action: PayloadAction<IAuthResponse>) => {
            state.accessToken = action.payload.accessToken
            state.expiresAt = Date.now() + (action.payload.expiresAt * 1000)
            state.isAuthenticated = true
            state.user = action.payload.user
        },

        logout: (state) => {
            state.accessToken = null
            state.expiresAt = null
            state.isAuthenticated = false
            state.user = null
        },

        setInit: (state) => {
            state.isInit = true
        }
    }
})

export const { setAuth, logout, setInit } = authSlice.actions
export default authSlice.reducer