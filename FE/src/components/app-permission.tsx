import { memo, useState, useEffect, useMemo } from "react"
import {
  FormField,
  FormItem,
  FormMessage,
} from "@/components/ui/form"
import {
    Card,
    CardDescription,
    CardContent,
    CardHeader,
    CardTitle,
    // CardFooter
} from "@/components/ui/card"
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from "@/components/ui/accordion"
import { ScrollArea } from "@/components/ui/scroll-area"
import { Checkbox } from "@/components/ui/checkbox"
import { Label } from "@/components/ui/label"
import type { IPermission } from "@/interfaces/user.interface"
import { useWatch, useFormContext } from "react-hook-form"
import { isSuccessResponse } from "@/utils/helper"
import { Button } from "@/components/ui/button"
import type { IApiOk, IPaginate } from "@/interfaces/base.interface"

const getModuleTitle = (key: string) : string => {
    const moduleTitle: Record<string, string> = {
        permissions: 'Quản lý danh sách quyền',
        users: 'Quyền thành viên',
        user_catalogues: 'Quyền nhóm thành viên',
        attribute_catalogues: 'Quyền nhóm thuộc tính',
        attributes: 'Quyền thuộc tính',
        post_catalogues: 'Quyền nhóm bài viết',
        posts: 'Quyền bài viết',
        product_catalogues: 'Quyền nhóm sản phẩm',
        products: 'Quyền sản phẩm',
    }
    return moduleTitle[key] || key
}

export interface IPermissionModule {
    title: string,
    permissions: IPermission[]
}

export interface IGroupPermission {
    [key: string]: IPermissionModule
}

interface AppPermissionProps {
    permissions: IApiOk<IPermission[] | IPaginate<IPermission>> | undefined
}

const AppPermission = ({
    permissions
}: AppPermissionProps) => {

    const form = useFormContext()
    const [permissionCount, setPermissionCount] = useState<{selected: number, total: number}>({selected: 0, total: 0})

    const selectedPermissions = useWatch({
        control: form.control,
        name: 'permissions',
        defaultValue: []
    })

    const permissionGroup = useMemo<IGroupPermission>(() => {
        if(!permissions || !isSuccessResponse(permissions) || !permissions.data) return {}

        const permissionList = permissions.data as unknown as IPermission[]
        const result = permissionList.reduce((acc: IGroupPermission, permission: IPermission) => {
            const module = permission.module
            if(!acc[module]){
                acc[module] = {
                    title: getModuleTitle(module),
                    permissions: []
                }
            }
            acc[module].permissions.push(permission)
            return acc
        }, {})

        const totalCount:number = Object.values(result).reduce((count, module) => count + module.permissions.length, 0)
        setPermissionCount(prev => ({...prev, total: totalCount}))

        return result

    }, [permissions])

    const handlePermissionChange = (permissionId: number, checked: boolean) => {
        const currentPermission: number[] = form.getValues('permissions') || []
        let newPermissions: number[]
        if(checked) {
            newPermissions = [...currentPermission, permissionId]
        }else {
            newPermissions = currentPermission.filter(id => id !== permissionId)
        }
        form.setValue('permissions', newPermissions)
    }

    const isModuleChecked = (module: IPermission[]): boolean => {
        return module.every(permission => selectedPermissions.includes(permission.id))
    }
    
    const handleModulePermissionChange = (modulePermission: IPermission[], checked: boolean) => {
        const currentPermission: number[] = form.getValues('permissions') || []
        let newPermissions: number[]
        const modulePermissionId = modulePermission.map(permission => permission.id)
        if(checked) {
            newPermissions = [...currentPermission, ...modulePermissionId]
        }else {
            newPermissions = currentPermission.filter((id: number) => !modulePermissionId.includes(id))
        }
        form.setValue('permissions', newPermissions)
    }
    
    const hanldeDeSelectedAllPermission = () => {
        form.setValue('permissions', [],{shouldValidate: true})
    }   

    const hanldeSelectedAllPermission = () => {
        const allPermission = Object.values(permissionGroup).flatMap(
            module => module.permissions.map(permission => permission.id)
        )
        form.setValue('permissions', allPermission, {shouldValidate: true})
    }

    useEffect(() => {
        if(Array.isArray(selectedPermissions)) {
            setPermissionCount(prev => ({...prev, selected: selectedPermissions.length}))
        }else {
            setPermissionCount(prev => ({...prev, selected: 0}))
        }
    }, [selectedPermissions])

    return (
        <Card className="rounded-[5px] mb-[30px]">
            <CardHeader className="border-b">
                <CardTitle className="uppercase">Phân Quyền</CardTitle>
                <CardDescription>Chọn các quyền mà nhóm thành viên có thể thực hiện được. Nhấn vào tên module để xem chi tiết danh sách quyền</CardDescription>
            </CardHeader>
            <CardContent>
                <div className="flex justify-between items-center mb-[20px]">
                    <div className="text-sm text-blue-600">
                        Đã chọn: <span>{permissionCount.selected}</span> / <span>{permissionCount.total}</span> quyền
                    </div>
                    <div className="flex space-x-2">
                        <Button
                            type="button"
                            className="text-blue-600 hover:text-blue-900 text-sm cursor-pointer"
                            variant="ghost"
                            onClick={hanldeSelectedAllPermission}
                        >Chọn tất cả</Button>
                        <Button
                            type="button"
                            className="text-gray-600 hover:text-gray-900 text-sm cursor-pointer"
                            variant="ghost"
                            onClick={hanldeDeSelectedAllPermission}
                        >Bỏ chọn tất cả</Button>
                    </div>
                </div>
                <FormField
                    control={form.control}
                    name="permissions"
                    render={() => (
                        <FormItem>
                            <FormMessage className="mb-[20px]"/>
                        </FormItem>
                    )}
                />
                <ScrollArea className="h-[400px] p-4">
                    <Accordion type="multiple" className="w-full" defaultValue={['permissions']}>

                        {Object.entries(permissionGroup).map(([moduleKey, module]) => (
                            <AccordionItem 
                                value={moduleKey}
                                key={moduleKey}
                                className="border rounded-[10px] mb-[15px] data-[state=open]:pb-[15px]"
                            >
                                <div className="flex w-full relative">
                                    <div className="absolute left-4 top-1/2 -translate-y-1/2 z-10">
                                        <Checkbox
                                            id={`module-${moduleKey}`}
                                            className="size-4 rounded-sm"
                                            checked={isModuleChecked(module.permissions)}
                                            onCheckedChange={(checked) => handleModulePermissionChange(module.permissions, checked === true)}
                                        />
                                    </div>
                                    <AccordionTrigger className="w-full py-3 pl-12 pr-4 hover:bg-slate-50 hover:no-underline rounded-t-md flex items-center">
                                        <Label htmlFor={`module-${moduleKey}`} className="text-blue font-normal cursor-pointer">
                                            {module.title}
                                        </Label>
                                    </AccordionTrigger>
                                </div>
                                
                                <AccordionContent className="px-4 pt-2 pb-4">
                                    <div className="grid grid-cols-4 gap-y-2 pl-10">
                                        {module.permissions.map((permission) => (
                                            <div className="flex items-center space-x-2" key={permission.id}>
                                                <Checkbox
                                                    id={`moduleKey-${permission.id}`}
                                                    className="size-4 rounded-sm"
                                                    checked={selectedPermissions.includes(permission.id)}
                                                    onCheckedChange={(checked) => handlePermissionChange(permission.id, checked === true)}
                                                />
                                                <Label className="text-sm font-normal cursor-pointer" htmlFor={`moduleKey-${permission.id}`}>
                                                    {permission.title} 
                                                </Label>
                                            </div>
                                        ))}
                                    </div>
                                </AccordionContent>
                            </AccordionItem>
                        ))}
                        
                    </Accordion>
                </ScrollArea>

            </CardContent>
        </Card>
    )
}

export default memo(AppPermission)