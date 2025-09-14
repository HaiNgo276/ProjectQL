import { type ReactNode, useRef, useEffect, useMemo, useState } from "react";
import { useNavigate } from "react-router-dom";
import { useSelector } from "react-redux";
import type { RootState } from "@/stores";
import { toast } from "sonner";

interface PermissionGroupProps {
    children: ReactNode,
    permissionName: string,
    fallback?: string
}

export const PermissionGuard = ({
    children,
    permissionName,
    fallback = '/dashboard'
}: PermissionGroupProps) => {
    const navigate = useNavigate()
    const[allow, setAllow] = useState<boolean | null>(null)
    const toastTriggered = useRef<boolean>(false)

    const auth = useSelector((state: RootState) => state.auth)
    const userPermissions = useMemo(() => auth.user?.permissions || [], [auth.user])
   
    useEffect(() => {
        const hasPermission =  permissionName ? userPermissions.includes(permissionName) : true

        if(!hasPermission) {
            if(!toastTriggered.current) {
                toastTriggered.current = true
                setTimeout(() => {
                    toast.error("Bạn không có quyền thực hiện chức năng này", { duration: 3000 })
                }, 100)
            }
            const timeout = setTimeout(() => {
                navigate(fallback, { replace: true })
            }, 300)
            setAllow(false)
            return () => {
                clearTimeout(timeout)
            }
        }else{
            setAllow(true)
        }
    }, [permissionName, navigate, fallback, userPermissions])

    // if(allow == true) return <div>Đang tiến hành kiểm tra quyền ...</div>
    if(allow == false) return null;

    return <>{children}</>
}