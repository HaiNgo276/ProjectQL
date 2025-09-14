import type { RouteObject } from "react-router-dom";
import PostCatalogueIndex from "@/pages/post/catalogue";
// import PostIndex from "@/pages/post/post";
import { PermissionGuard } from "@/guard/permission.guard";
import PostCatalogueSave from "@/pages/post/catalogue/save";
// import PostSave from "@/pages/post/post/save";
export const postRoute: RouteObject[] = [
    {
        path:'/post_catalogues',
        element: (
            <PermissionGuard permissionName="post_catalogues:index">
                <PostCatalogueIndex/>
            </PermissionGuard>
        )
    },
    {
        path:'/post_catalogues/create',
        element: (
            <PermissionGuard permissionName="post_catalogues:store">
                <PostCatalogueSave/>
            </PermissionGuard>
        )
    },
    {
        path:'/post_catalogues/edit/:id',
        element: (
            <PermissionGuard permissionName="post_catalogues:update">
                <PostCatalogueSave/>
            </PermissionGuard>
        )
    },
    // {
    //     path: '/users',
    //     element: <UserIndex/>
    // },
    // {
    
    //     path: '/users/create',
    //     element: <UserSave/>
    // },
    // {
    
    //     path: '/users/edit/:id',
    //     element: <UserSave/>
    // }
]