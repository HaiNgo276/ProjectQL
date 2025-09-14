import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from "@/components/ui/card"

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select"
import type { TSelectOptionItem } from "@/config/constant"
import type { ReactNode } from "react"

interface ICartSelectProps {
    heading: string,
    data: TSelectOptionItem[],
    placeholder?: string,
    value: string,
    children?: ReactNode,
    onSelectChange: (value: string) => void
}

const CardSelect = ({
    heading,
    data,
    placeholder = 'Chọn Giá Trị',
    value,
    children,
    onSelectChange
}: ICartSelectProps) => {

    return (
        <Card className="rounded-[5px] pt-[10px] mb-[20px] pb-[15px]">
            <CardHeader className="border-b pb-[10px] custom-padding">
                <CardTitle className="uppercase font-normal">{heading}</CardTitle>
            </CardHeader>
            <CardContent className="px-[15px]">
                <Select onValueChange={onSelectChange} value={value}>
                    <SelectTrigger className="w-full cursor-pointer">
                        <SelectValue placeholder={placeholder} />
                    </SelectTrigger>
                    <SelectContent>
                        {data && data.map(item => <SelectItem key={item.value} value={item.value}>{item.label}</SelectItem>)}
                    </SelectContent>
                </Select>
                {children}
            </CardContent>
        </Card>
    )

}

export default CardSelect