import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from "@/components/ui/form"
import {
    Card,
    CardDescription,
    CardContent,
    CardHeader,
    CardTitle,
    CardFooter
} from "@/components/ui/card"
import * as z from "zod"
import useCrud from "@/hooks/use-crud"
import type { IUserCatalogue, IPermission } from "@/interfaces/user.interface"
import { Input } from "@/components/ui/input"
import { Textarea } from "@/components/ui/textarea"
import { Button } from "@/components/ui/button"
import { useEffect, useRef } from "react"
import { isSuccessResponse } from "@/utils/helper"
import useApi from "@/hooks/use-api"
import AppPermission from "@/components/app-permission"
const formConfig = {
    schema: z.object({
        name: z.string().min(1, {message: 'Bạn chưa nhập trường Tiêu đề nhóm'}),
        canonical: z.string().min(1, {message: 'Bạn chưa nhập vào trường từ khóa cho nhóm'}),
        description: z.string().optional(),
        permissions: z.array( z.number()).min(1, {message: 'Bạn phải chọn ít nhất 1 quyền'})
    }),
    defaultValues: {
        name: '',
        canonical: '',
        description: ''
    },
    createTitle: 'Thêm mới nhóm thành viên',
    editTitle: 'Cập nhật nhóm thành viên',
    endpoint: 'v1/user_catalogues',
    indexRoute: '/user_catalogues'
}

export type TFormValues = z.infer<typeof formConfig.schema>


const UserCatalogueSave = () => {


    const api = useApi()

    const formResetRef = useRef<boolean>(false)
    const { data: permissions } = api.usePaginate<IPermission>('v1/permissions', { type: 'all', sort: 'name,asc' })
    const { 
        form, 
        isUpdateMode,
        record, 
        handleFormCrudSubmit 
    } = useCrud<TFormValues, IUserCatalogue>(formConfig)
  
    // useEffect(() => {
    //     console.log(permissionGroup)
    // },[permissionGroup])

    useEffect(() => {
        if(isSuccessResponse(record) && isUpdateMode && !formResetRef.current){
            const formData  = {
                ...record.data
            }
            setTimeout(() => {
                form.reset(formData)
                formResetRef.current = true
            }, 150)
        }
    }, [record, isUpdateMode, form])

    return (
        <>
            <div className="dashboard-container">
                <div className="flex flex-1 flex-col gap-4 p-4 bg-[#f3f3f4] pt-[20px]" data-slot="container">
                    <div className="grid grid-cols-12 gap-4">
                        <div className="col-span-5">
                            <h2 className="mb-[20px] text-[20px] font-semibold uppercase">Chú ý</h2>
                            <p className="mb-[10px]">Nhập đầy đủ các thông tin dưới đây</p>
                            <p>Lưu ý: Các trường đánh dấu <span className="text-[#f00000]">(*)</span> là bắt buộc</p>
                        </div>
                        <div className="col-span-7">
                            <Form {...form}>
                                <form onSubmit={form.handleSubmit(handleFormCrudSubmit)}>
                                    <Card className="rounded-[5px] mb-[30px]">
                                        <CardHeader className="border-b">
                                            <CardTitle className="uppercase">Thông tin chung</CardTitle>
                                            <CardDescription className="text-[#f00000]">Nhập đầy đủ thông tin theo các trường bên dưới</CardDescription>
                                        </CardHeader>
                                        <CardContent>
                                            <div className="grid grid-cols-2 gap-4 mb-[15px]">
                                                <div className="col-span-1">
                                                    <FormField 
                                                        control={form.control}
                                                        name="name"
                                                        render={({field}) => (
                                                            <FormItem>
                                                                <FormLabel>Tiêu đề nhóm</FormLabel>
                                                                <FormControl>
                                                                    <Input autoComplete="off" {...field} />
                                                                </FormControl>
                                                                <FormMessage />
                                                            </FormItem>
                                                        )}
                                                    />
                                                </div>
                                                <div className="col-span-1">
                                                    <FormField 
                                                        control={form.control}
                                                        name="canonical"
                                                        render={({field}) => (
                                                            <FormItem>
                                                                <FormLabel>Từ khóa nhóm</FormLabel>
                                                                <FormControl>
                                                                    <Input autoComplete="off" {...field} />
                                                                </FormControl>
                                                                <FormMessage />
                                                            </FormItem>
                                                        )}
                                                    />
                                                </div>
                                            </div>
                                            <FormField 
                                                control={form.control}
                                                name="description"
                                                render={({field}) => (
                                                    <FormItem>
                                                        <FormLabel>Mô tả</FormLabel>
                                                        <FormControl>
                                                            <Textarea autoComplete="off" {...field} />
                                                        </FormControl>
                                                        <FormMessage />
                                                    </FormItem>
                                                )}
                                            />
                                        </CardContent>
                                        <CardFooter>
                                            <Button type="submit" className="bg-[#1a7bb9] rounded-[5px] font-light cursor-pointer">
                                                Lưu thông tin
                                            </Button>
                                        </CardFooter>
                                    </Card>
                                    <AppPermission permissions={permissions}/>
                                </form>
                            </Form> 
                        </div>
                    </div>
                </div>

            </div>
        </>
    )
}

export default UserCatalogueSave