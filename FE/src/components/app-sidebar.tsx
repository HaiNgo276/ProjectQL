import * as React from "react"
import {
  GalleryVerticalEnd,
} from "lucide-react"

import { NavMain } from "@/components/nav-main"
import { NavUser } from "@/components/nav-user"
import { TeamSwitcher } from "@/components/team-switcher"
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarHeader,
  SidebarRail,
} from "@/components/ui/sidebar"
import type { RootState } from "@/stores"
import { useSelector } from "react-redux"
import { useMemo } from "react"
import { useLocation } from "react-router-dom"
import { useState } from "react"
import { initNav } from "@/config/constant"



export function AppSidebar({ ...props }: React.ComponentProps<typeof Sidebar>) {
    const location = useLocation()
    const auth =  useSelector((state: RootState) => state.auth)
    const data = useMemo(() => {
        return {
            user: {
                name: auth.user?.name || '',
                email: auth.user?.email || '',
                avatar: auth.user?.image || '',
            },
            teams: [
                {
                name: "Acme Inc",
                logo: GalleryVerticalEnd,
                plan: "Enterprise",
                },
            ],
        }
    }, [auth])

    const [navItems] = useState(() => {
        const initialNav = initNav
        return initialNav.map((nav) => {
            const isActive = nav.items.some(item => location.pathname.startsWith(item.url))

            return {
                ...nav,
                isActive: isActive
            }
        })
    })


  return (
    <Sidebar collapsible="icon" {...props}>
      <SidebarHeader>
        <TeamSwitcher teams={data.teams} />
      </SidebarHeader>
      <SidebarContent>
        <NavMain items={navItems} />
      </SidebarContent>
      <SidebarFooter>
        <NavUser user={data.user} />
      </SidebarFooter>
      <SidebarRail />
    </Sidebar>
  )
}

