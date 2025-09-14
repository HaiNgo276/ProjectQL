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
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar"
import * as z from "zod"
import useCrud from "@/hooks/use-crud"
import type { IUserCatalogue, IUser } from "@/interfaces/user.interface"
import { Input } from "@/components/ui/input"
import { Button } from "@/components/ui/button"
import { useEffect, useMemo, useRef, useState } from "react"
import { isSuccessResponse } from "@/utils/helper"
import { useParams } from "react-router-dom"
import { MultiSelect } from "@/components/multi-select"
import useApi from "@/hooks/use-api"

const createSchema = z.object({
    name: z.string().min(1, {message: 'Bạn chưa nhập tên thành viên'}),
    email: z.string().min(1, {message: 'Bạn chưa nhập vào email'}).email({message: 'Email không đúng định dạng'}),
    password: z.string().min(6, {message: 'Mật khẩu phải ít nhất có 6 kí tự'}),
    confirmPassword: z.string().min(6, {message: 'Mật khẩu phải ít nhất có 6 kí tự'}),
    // birthday: z.string().min(1, {message: 'Bạn chưa nhập vào ngày sinh'}),
    image: z.instanceof(File, {message: 'Bạn phải chọn ảnh đại diện'}),
    userCatalogues: z.array(z.number()).min(1, {message: 'Bạn phải chọn ít nhất 1 nhóm thành viên'})
}).refine((data) => data.password === data.confirmPassword, {
    message: 'Mật khẩu xác nhận không khớp',
    path: ['confirmPassword']
})

const updateSchema = z.object({
    name: z.string().min(1, {message: 'Bạn chưa nhập tên thành viên'}),
    email: z.string().min(1, {message: 'Bạn chưa nhập vào email'}).email({message: 'Email không đúng định dạng'}),
    // birthday: z.string().min(1, {message: 'Bạn chưa nhập vào ngày sinh'}),
    image: z.union([z.instanceof( File), z.undefined(), z.null()]).optional(),
    userCatalogues: z.array(z.number()).min(1, {message: 'Bạn phải chọn ít nhất 1 nhóm thành viên'})
})

export type TFormValues = z.infer<typeof createSchema> | z.infer<typeof updateSchema>

const formConfig = (isUpdateMode: boolean) => ({
    schema: isUpdateMode ? updateSchema : createSchema,
    defaultValues: {
        name: '',
        email: '',
        password: '',
        confirmPassword: '',
        birthday: '',
        image: undefined,
        userCatalogues: []
    },
    createTitle: 'Thêm mới thành viên',
    editTitle: 'Cập nhật thành viên',
    endpoint: 'v1/users',
    indexRoute: '/users',
    mapToRequest: (values: TFormValues): TFormValues => {
        const formData = new FormData()
        formData.append('name', values.name)
        formData.append('email', values.email)
        if('password' in values && 'confirmPassword' in values && values.password && values.confirmPassword) {
            formData.append('password', values.password)
            formData.append('confirmPassword', values.confirmPassword)
        }
        values.userCatalogues.forEach((catalogueId) => {
            formData.append('userCatalogues[]', catalogueId.toString())
        })
        if(values.image instanceof File && values.image !== undefined) {
            formData.append('image', values.image)
        }
        if(isUpdateMode) {
            formData.append('_method', 'PUT')
        }
        return formData as unknown as TFormValues
    }
})


const UserSave = () => {

    const api = useApi()
    const { id } = useParams()
    const isUpdateMode = !!id
    const formResetRef = useRef<boolean>(false)

    const { 
        form, 
        record, 
        handleFormCrudSubmit 
    } = useCrud<TFormValues, IUser>(formConfig(isUpdateMode))
    
    const [selectedUserCatalogues, setSelectedUserCatalogues] = useState<string[]>([])
    const [multipleSelectKey, setMultipleSelectKey] = useState<number>(0)

    const { data: userCatalogues } = api.usePaginate<IUserCatalogue>('v1/user_catalogues', { type: 'all' })

    const userCategory = useMemo(() => {
        if(!userCatalogues || !isSuccessResponse(userCatalogues)) return []

        const categoryData = userCatalogues.data as IUserCatalogue[]
        return categoryData.map(item => ({
            value: item.id.toString(),
            label: item.name
        }))
    }, [userCatalogues])

    // useEffect(() => {
    //     console.log(userCategory)
    // },[userCategory])

    useEffect(() => {
        if(isSuccessResponse(record) && isUpdateMode && !formResetRef.current){
            const userCataloguesStr: string[] = record.data.userCatalogues.map(id => id.toString())
            setMultipleSelectKey(prev => prev + 1)
            setSelectedUserCatalogues(userCataloguesStr)

            const formData  = {
                ...record.data,
                image: undefined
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
                                            <div className="flex justify-between items-center">
                                                <div>
                                                    <CardTitle className="uppercase">Thông tin chung</CardTitle>
                                                    <CardDescription className="text-[#f00000]">Nhập đầy đủ thông tin theo các trường bên dưới</CardDescription>
                                                </div>
                                                {isSuccessResponse(record) && 
                                                    <Avatar>
                                                        <AvatarImage src={record.data.image} />
                                                        <AvatarFallback>CN</AvatarFallback>
                                                    </Avatar>
                                                }
                                            </div>
                                            
                                        </CardHeader>
                                        <CardContent>
                                            <div className="grid grid-cols-2 gap-4 mb-[15px]">
                                                <div className="col-span-1">
                                                    <FormField 
                                                        control={form.control}
                                                        name="name"
                                                        render={({field}) => (
                                                            <FormItem>
                                                                <FormLabel>Tên thành viên</FormLabel>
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
                                                        name="email"
                                                        render={({field}) => (
                                                            <FormItem>
                                                                <FormLabel>Email</FormLabel>
                                                                <FormControl>
                                                                    <Input autoComplete="off" {...field} />
                                                                </FormControl>
                                                                <FormMessage />
                                                            </FormItem>
                                                        )}
                                                    />
                                                </div>
                                            </div>
                                            {!isUpdateMode && (
                                                <div className="grid grid-cols-2 gap-4 mb-[15px]">
                                                    <div className="col-span-1">
                                                        <FormField 
                                                            control={form.control}
                                                            name="password"
                                                            render={({field}) => (
                                                                <FormItem>
                                                                    <FormLabel>Nhập mật khẩu</FormLabel>
                                                                    <FormControl>
                                                                        <Input type="password" autoComplete="off" {...field} />
                                                                    </FormControl>
                                                                    <FormMessage />
                                                                </FormItem>
                                                            )}
                                                        />
                                                    </div>
                                                    <div className="col-span-1">
                                                        <FormField 
                                                            control={form.control}
                                                            name="confirmPassword"
                                                            render={({field}) => (
                                                                <FormItem>
                                                                    <FormLabel>Nhập lại mật khẩu</FormLabel>
                                                                    <FormControl>
                                                                        <Input type="password" autoComplete="off" {...field} />
                                                                    </FormControl>
                                                                    <FormMessage />
                                                                </FormItem>
                                                            )}
                                                        />
                                                    </div>
                                                </div>
                                            )}
                                            <div className="grid grid-cols-1 gap-4 mb-[15px]">
                                                <div className="col-span-1">
                                                    <FormField 
                                                        control={form.control}
                                                        name="image"
                                                        render={({field: { onChange, ref}}) => (
                                                            <FormItem>
                                                                <FormLabel>Ảnh đại diện</FormLabel>
                                                                <FormControl>
                                                                    <Input 
                                                                        id="image" 
                                                                        type="file" 
                                                                        ref={ref}
                                                                        autoComplete="off"
                                                                        onChange={(e) => {
                                                                            const file = e.target.files && e.target.files.length > 0 ? e.target.files[0] : undefined
                                                                            onChange(file)
                                                                        }} 
                                                                    />
                                                                </FormControl>
                                                                <FormMessage />
                                                            </FormItem>
                                                        )}
                                                    />
                                                </div>
                                            </div>
                                            <div className="grid grid-cols-1 gap-4 mb-[15px]">
                                                <div className="col-span-1">
                                                    <FormField 
                                                        control={form.control}
                                                        name="userCatalogues"
                                                        render={({field}) => (
                                                            <FormItem>
                                                                <FormLabel>Chọn nhóm thành viên</FormLabel>
                                                                <FormControl>
                                                                    <MultiSelect
                                                                        key={multipleSelectKey}
                                                                        options={userCategory}
                                                                        onValueChange={(values) => {
                                                                            field.onChange(values.map(val => Number(val)))
                                                                        }}
                                                                        placeholder="Chọn nhóm thành viên"
                                                                        variant="inverted"
                                                                        animation={2}
                                                                        maxCount={3}
                                                                        defaultValue={selectedUserCatalogues}
                                                                    />
                                                                </FormControl>
                                                                <FormMessage />
                                                            </FormItem>
                                                        )}
                                                    />
                                                </div>
                                            </div>
                                        </CardContent>
                                        <CardFooter>
                                            <Button type="submit" className="bg-[#1a7bb9] rounded-[5px] font-light cursor-pointer">
                                                Lưu thông tin
                                            </Button>
                                        </CardFooter>
                                    </Card>
                                </form>
                            </Form> 
                        </div>
                    </div>
                </div>

            </div>
        </>
    )
}

export default UserSave