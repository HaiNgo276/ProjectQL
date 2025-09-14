import type { RouteObject } from "react-router-dom";
import Login from "@/pages/auth/Login";

export const authRoute: RouteObject[] = [
    {
        path: '/forgot-password',
        element: <Login />
    }
]