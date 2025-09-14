import type { RouteObject } from "react-router-dom";
import UserCatalogueIndex from "@/pages/user/catalogue";
import UserIndex from "@/pages/user/user";
import UserCatalogueSave from "@/pages/user/catalogue/save";
import { PermissionGuard } from "@/guard/permission.guard";
import UserSave from "@/pages/user/user/save";
export const userRoute: RouteObject[] = [
    {
        path:'/user_catalogues',
        element: (
            <PermissionGuard permissionName="user_catalogues:index">
                <UserCatalogueIndex/>
            </PermissionGuard>
        )
    },
    {
        path:'/user_catalogues/create',
        element: (
            <PermissionGuard permissionName="user_catalogues:store">
                <UserCatalogueSave/>
            </PermissionGuard>
        )
    },
    {
        path:'/user_catalogues/edit/:id',
        element: (
            <PermissionGuard permissionName="user_catalogues:update">
                <UserCatalogueSave/>
            </PermissionGuard>
        )
    },
    {
        path: '/users',
        element: <UserIndex/>
    },
    {
    
        path: '/users/create',
        element: <UserSave/>
    },
    {
    
        path: '/users/edit/:id',
        element: <UserSave/>
    }
]