import { createBrowserRouter } from "react-router-dom";
import type { RouteObject } from "react-router-dom";
import Login from "@/pages/auth/Login";
import Dashboard from "@/pages/layout/home/Dashboard";
import Layout from "@/pages/layout/Layout";
import { NoRequireAuth, RequireAuth } from "@/guard/auth.guard";
import { AuthProvider } from "@/providers/auth.provider";
import { userRoute } from "./modules/user";
import { postRoute } from "./modules/post";

const routes: RouteObject[] = [
    {
        path: '/admin',
        element: (
            <NoRequireAuth>
                <Login />
            </NoRequireAuth>
        )
    },
    {
        path: '/',
        element: (
            <AuthProvider>
                <RequireAuth>
                    <Layout />
                </RequireAuth>
            </AuthProvider>
            
        ),
        children: [
            {
                path: '/dashboard',
                element: <Dashboard />
            },
            ...userRoute,
            ...postRoute
        ]
        
    },
];

const router = createBrowserRouter(routes)
export default router