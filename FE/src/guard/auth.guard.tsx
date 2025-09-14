import { Navigate } from "react-router-dom";
import { useSelector } from "react-redux";
import type { RootState } from "@/stores";

export const RequireAuth = ({ children } : {children: React.ReactElement}) => {
    const auth = useSelector((state:RootState) => state.auth)
    const isAuthenticated = auth.isAuthenticated && !!auth.accessToken
    const isTokenValid = auth.expiresAt ? auth.expiresAt > Date.now() : false
    if(!isAuthenticated || (isAuthenticated  && !isTokenValid )){
        return <Navigate to="/admin" replace />
    }
    return children
}

export const NoRequireAuth = ({ children }: { children: React.ReactElement }) => {
    const auth = useSelector((state:RootState) => state.auth)
    const isAuthenticated = auth.isAuthenticated && !!auth.accessToken
    const isTokenValid = auth.expiresAt ? auth.expiresAt > Date.now() : false

    if(isAuthenticated &&  isTokenValid){
        return <Navigate to="/dashboard" replace />
    }
    return children
}