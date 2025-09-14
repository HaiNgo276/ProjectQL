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
import { useFormContext } from "react-hook-form"
import { Input } from "@/components/ui/input"
import AppEditor from "./app-editor"

const AppGeneral = () => {

    const form = useFormContext()

    return (
        <Card className="rounded-[5px] pt-[10px] mb-[20px]">
            <CardHeader className="border-b pb-[10px] custom-padding">
                <CardTitle className="uppercase font-normal"> Thông tin chung </CardTitle>
            </CardHeader>
            <CardContent>
                <FormField 
                    control={form.control}
                    name="name"
                    render={({field}) => (
                        <FormItem className="mb-[20px]">
                            <FormLabel>Tiêu đề</FormLabel>
                            <FormControl>
                                <Input autoComplete="off" {...field} />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />

                <FormField 
                    control={form.control}
                    name="description"
                    render={({field}) => (
                        <FormItem className="mb-[20px]">
                            <FormLabel>Mô tả</FormLabel>
                            <FormControl>
                                <AppEditor
                                    className="description"
                                    onChange={field.onChange}
                                    value={field.value || ''}
                                />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />

                <FormField 
                    control={form.control}
                    name="content"
                    render={({field}) => (
                        <FormItem>
                            <FormLabel>Nội dung</FormLabel>
                            <FormControl>
                                <AppEditor
                                    className="content"
                                    onChange={field.onChange}
                                    value={field.value || ''}
                                />
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    )}
                />
            </CardContent>
        </Card>
    )
}

export default AppGeneral