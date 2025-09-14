import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormMessage,
} from "@/components/ui/form"
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from "@/components/ui/card"
import * as z from 'zod'
import { Input } from "@/components/ui/input"
import { Button } from "@/components/ui/button"
import useApi from "@/hooks/use-api"
import type { IPostCatalogue } from "@/interfaces/post.interface"
import useCrud from "@/hooks/use-crud"
import { useParams } from "react-router-dom"
import { useEffect, useMemo } from "react"
import AppAlbum from "@/components/app-album"
import { isSuccessResponse } from "@/utils/helper"
import AppGeneral from "@/components/app-general"
import AppSeo from "@/components/app-seo"
import type { TSelectOptionItem } from "@/config/constant"
import { publish } from "@/config/constant"
import CardSelect from "@/components/card-select"

const schema = z.object({
    name: z.string().min(1, {message: 'Tên nhóm bài viết là bắt buộc'}),
    canonical: z.string().min(1, {message: 'Bạn phải nhập vào đường dẫn'}),
    parentId: z.string().optional(),
    description: z.string().optional(),
    metaTitle: z.string().optional(),
    metaKeyword: z.string().optional(),
    metaDescription: z.string().optional(),
    content: z.string().optional(),
    image: z.union([z.instanceof(File), z.undefined(), z.null()]).optional(),
    publish: z.string().optional(),
    album: z.array(z.object({ path: z.string()})).optional()
})

export type TFormValues = z.infer<typeof schema>

const formConfig = (isUpdateMode: boolean) => ({
    schema: schema,
    defaultValues: {
        name: '',
        description: '',
        content: '',
        parentId: '0',
        publish: '2',
        metaTitle: '',
        metaKeyword: '',
        metaDescription: '',
        canonical: '',

    },
    createTitle: 'Thêm mới bài viết',
    editTitle: 'Cập nhật bài viết',
    endpoint: 'v1/post_catalogues',
    indexRoute: '/post_catalogues',
    mapToRequest: (values: TFormValues): TFormValues => {
        
        const formData = new FormData()
        Object.entries(values).forEach(([key, value]) => {
            if(key === 'image' || key === 'album') {
                return
            }
            if(value !== undefined && value !== null) {
                formData.append(key, value?.toString())
            }
        })

        if(values.image instanceof File && values.image !== undefined) {
            formData.append('image', values.image)
        }

        if(values.album && Array.isArray(values.album) && values.album.length > 0){
            values.album.forEach((file, index) => {
                formData.append(`album[${index}][path]`, file.path)
            })
        }
        if(isUpdateMode) {
            formData.append('_method', 'PUT')
        }
        return formData as unknown as TFormValues
    }
})


const PostCatalogueSave = () => {

    const api = useApi()
    const { id } = useParams()
    const isUpdateMode = !!id
    const parentCategoryData = api.usePaginate<IPostCatalogue>('/v1/post_catalogues', { type: 'all', sort: 'lft,asc'})

    const parentCategory: TSelectOptionItem[] = useMemo(() => {
        if(isSuccessResponse(parentCategoryData.data)) {
            const categoryData = parentCategoryData.data.data as IPostCatalogue[]
            return [
                { value: '0', label: '[Root]'},
                ...categoryData.map(item => ({
                    value: item.id.toString(),
                    label: `${"|--".repeat(item.level > 0 ? item.level - 1 : 0)}${item.name}`
                }))
            ]
        }
        return []
    }, [parentCategoryData])

    useEffect(() => {
        console.log(parentCategory)
    }, [parentCategory])

    const { 
        form, 
        record, 
        handleFormCrudSubmit 
    } = useCrud<TFormValues, IPostCatalogue>(formConfig(isUpdateMode))

    useEffect(() => {
        const subscriptions = form.watch((values, {name, type}) => {
            console.log('Giá trị thay đổi: ', name, 'Giá trị mới: ', values)
        })

        return () => subscriptions.unsubscribe()
    }, [form])


    return (
        <div className="dashboard-container">
            <div className="flex flex-1 flex-col gap-4 p-4 bg-[#f3f3f4] pt-[20px]" data-slot="container">
                <Form {...form}>
                    <form onSubmit={form.handleSubmit(handleFormCrudSubmit)}>
                        <div className="grid grid-cols-12 gap-4 ">
                            <div className="col-span-9">
                                <AppGeneral/>
                                <AppAlbum name="album" data={isSuccessResponse(record) ? record.data.album : []}/>
                                <AppSeo/>  
                                <div className="mt-[20px] text-right">
                                    <Button type="submit" className="bg-[#1a7bb9] rounded-[5px] font-light cursor-pointer">
                                        Lưu lại
                                    </Button>
                                </div>
                            </div>
                            <div className="col-span-3">
                                {parentCategory && parentCategory.length && Array.isArray(parentCategory) && (
                                    <FormField 
                                        control={form.control}
                                        name="parentId"
                                        render={({field}) => (
                                            <FormItem className="mb-[20px]">
                                                <FormControl>
                                                    <CardSelect 
                                                        heading="Chọn danh mục cha"
                                                        data={parentCategory}
                                                        placeholder="Chọn danh mục cha"
                                                        value={field.value || '0'}
                                                        onSelectChange={field.onChange}
                                                    >
                                                        <div className="text-[#f00000] text-[12px] mt-[10px]">* Chọn Root nếu không có danh mục cha</div>
                                                    </CardSelect>
                                                </FormControl>
                                                <FormMessage />
                                            </FormItem>
                                        )}
                                    />
                                )}


                                <Card className="rounded-[5px] pt-[10px] mb-[20px] pb-[15px]">
                                    <CardHeader className="border-b pb-[10px] custom-padding">
                                        <CardTitle className="uppercase font-normal">Chọn Ảnh Đại Diện</CardTitle>
                                    </CardHeader>
                                    <CardContent className="px-[15px]">
                                        <FormField 
                                            control={form.control}
                                            name="image"
                                            render={({field: {onChange, ref}}) => (
                                                <FormItem className="mb-[20px]">
                                                    <FormControl>
                                                        <Input 
                                                            id="image"
                                                            type="file"
                                                            ref={ref}
                                                            onChange={(e) => {
                                                                const file = e.target.files && e.target.files.length > 0 ? e.target.files[0] : undefined
                                                                onChange(file)
                                                            }}
                                                            className="cursor-pointer"
                                                        />
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            )}
                                        />
                                        {isSuccessResponse(record) &&  record.data.image && record.data.image !== '' && <div className="h-[250px]"><img src={record.data.image} alt="" /></div>}
                                    </CardContent>
                                </Card>

                                <FormField 
                                    control={form.control}
                                    name="publish"
                                    render={({field}) => (
                                        <FormItem className="mb-[20px]">
                                            <FormControl>
                                                <CardSelect 
                                                    heading="Chọn trạng thái"
                                                    data={publish}
                                                    placeholder="Chọn trạng thái"
                                                    value={field.value || '2'}
                                                    onSelectChange={field.onChange}
                                                />
                                            </FormControl>
                                            <FormMessage />
                                        </FormItem>
                                    )}
                                />

                            </div>
                        </div>
                    </form>
                </Form>
            </div>
        </div>
    )
}

export default PostCatalogueSave