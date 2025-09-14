/* eslint-disable react-refresh/only-export-components */
import { createContext, useContext, useEffect, useRef } from "react";
import type { ReactNode } from "react";
import { useAppSelector } from "@/stores";
import { authService } from "@/services/auth/auth.service";

interface IAuthContext {
    isAuthenticated: boolean,
    isTokenValid: boolean
}

interface IAuthProviderProps {
    children: ReactNode
}

const AuthContext = createContext<IAuthContext | null>(null)

export const AuthProvider = ({children} : IAuthProviderProps) => {

    const hasAttempt = useRef<boolean>(false)
    const auth = useAppSelector((state) => state.auth)

    const isAuthenticated = auth.isAuthenticated && !!auth.accessToken
    const isTokenValid = auth.expiresAt ? auth.expiresAt > Date.now() : false
    
    useEffect(() => {

        
        if(isAuthenticated === true && isTokenValid === false && !hasAttempt.current){
            hasAttempt.current = true
            authService.refreshToken().then((newToken) => {
                console.log('RefreshToken thành công...', !!newToken);
            }). catch (error => {
                console.error('Refresh Token Thất bại: ', error)
            }) .finally(() => {
                hasAttempt.current = false
            })
        }

        if(!isAuthenticated){
            hasAttempt.current = false
        }

        return () => {

        }

    }, [isTokenValid, isAuthenticated])

    return (
        <AuthContext.Provider value={{isAuthenticated, isTokenValid}}>
            {children}
        </AuthContext.Provider>
    )
}

export const useAuthContext = () => useContext(AuthContext)

/**
 * A --> request --> token
 * B --> failed
 * C --> failed --> queue: chờ
 * 
 * 
 */