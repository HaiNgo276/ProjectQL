import {
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from "@/components/ui/form"
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from "@/components/ui/card"
import { useFormContext, useWatch } from "react-hook-form"
import { Input } from "./ui/input"
import { Textarea } from "./ui/textarea"
import { useState, useEffect } from "react"
import { DEFAULT_URL } from "@/config/constant"
import { toSlug } from "@/utils/helper"



const AppSeo = () => {
    
    const [seo, setSeo] = useState<{
        metaTitle: string,
        metaKeyword: string,
        metaDescription: string,
        fullUrl: string
    }>({
        metaTitle: '',
        metaKeyword: '',
        metaDescription: '',
        fullUrl: ''
    }) 

    const form = useFormContext()
    const { control }  = form
    const name = useWatch({
        control,
        name: 'name'
    }) as unknown as string

    const metaTitle = useWatch({
        control,
        name: 'metaTitle'
    }) as unknown as string

    const metaDescription = useWatch({
        control,
        name: 'metaDescription'
    }) as unknown as string

    const canonical = useWatch({
        control,
        name: 'canonical'
    }) as unknown as string

    useEffect(() => {
        setSeo(prev => ({
            ...prev,
            metaTitle: metaTitle || name ||'',
            metaDescription: metaDescription ||'',
            fullUrl: canonical ? `${DEFAULT_URL}/${toSlug(canonical)}.html` : `${DEFAULT_URL}`
        }))
    }, [name, metaTitle, metaDescription, canonical])

    return (
        <Card className="rounded-[5px] pt-[10px] mb-[20px]">
            <CardHeader className="border-b pb-[10px] custom-padding">
                <CardTitle className="uppercase font-normal"> Cấu hình SEO </CardTitle>
            </CardHeader>
            <CardContent>
                <div className="seoPreview mb-[20px] border-b pb-[20px]">
                    <div className="text-blue-600 font-normal text-[20px] mb-[5px]">{ seo.metaTitle || 'Bạn chưa nhập vào Tiêu đề SEO' }</div>
                    <div className="text-green-600 font-normal text-[16px] mb-[5px]">{ seo.fullUrl || 'Bạn chưa nhập vào Đường dẫn'}</div>
                    <div className="text-gray-700 font-normal text-[14px] mb-[5px]">{ seo.metaDescription || 'Bạn chưa nhập vào Mô tả SEO'}</div>
                </div>
                <FormField 
                    control={form.control}
                    name="metaTitle"
                    render={({field}) => (
                        <FormItem className="mb-[20px]">
                            <FormLabel>Tiêu đề SEO</FormLabel>
                            <FormControl>
                                <Input autoComplete="off" {...field} />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />
                <FormField 
                    control={form.control}
                    name="metaKeyword"
                    render={({field}) => (
                        <FormItem className="mb-[20px]">
                            <FormLabel>Từ khóa SEO</FormLabel>
                            <FormControl>
                                <Input autoComplete="off" {...field} />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />
                <FormField 
                    control={form.control}
                    name="metaDescription"
                    render={({field}) => (
                        <FormItem className="mb-[20px]">
                            <FormLabel>Mô tả SEO</FormLabel>
                            <FormControl>
                                <Textarea className="h-[168px]" autoComplete="off" {...field} />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />
                <FormField 
                    control={form.control}
                    name="canonical"
                    render={({field}) => (
                        <FormItem className="mb-[20px]">
                            <FormLabel>Đường dẫn</FormLabel>
                            <FormControl>
                                <Input autoComplete="off" {...field} />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />

            </CardContent>
        </Card>
    )
}
export default AppSeo