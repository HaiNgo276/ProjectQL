import {memo, useEffect, useState} from "react"

import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import type { IFilter } from "@/config/constant"
import { Input } from "./ui/input"
import { Button } from "./ui/button"
import { useSearchParams } from "react-router"

interface IAppFilterProps {
    filters: IFilter[]
    onFilterChange: (filters: Record<string,string>) => void
}

const AppFilter = ({
    filters,
    onFilterChange
}: IAppFilterProps) => {

    const [searchParams, setSearchParams] = useSearchParams()
    const [keyword, setKeyword] = useState<string>('')
    const [filterValues, setFilterValues] = useState<Record<string, string>>({})

    const handleFilter = (e: React.FormEvent) => {
        e.preventDefault()
        const filters: Record<string, string> = {...filterValues}
        filters.keyword = keyword

        onFilterChange(filters)
    }

    useEffect(() => {
        if(searchParams.get('keyword') && searchParams.get('keyword') !== null){
            const keywordStr = searchParams.get('keyword') || '' as unknown as string
            setKeyword(keywordStr)
        }
    }, [searchParams, setSearchParams])

    return (
        <form onSubmit={handleFilter}>
            <div className="flex items-center">
                {filters && filters.map(filter => (
                    <Select 
                        key={filter.key} 
                        defaultValue={filter.defaultValues ? filter.defaultValues : undefined}
                        onValueChange={(value) => setFilterValues(prev => ({
                            ...prev,
                            [filter.key]: value
                        }))}
                    >
                        <SelectTrigger className="w-[180px] mr-[10px] rounded-[5px] cursor-pointer">
                            <SelectValue placeholder={filter.placeholder}/>
                        </SelectTrigger>
                        <SelectContent>
                            {filter.options && filter.options.map(option => (
                                <SelectItem key={option.value} value={option.value}>{option.label}</SelectItem>
                            ))}    
                        </SelectContent>
                    </Select>
                ))}
                <div className="flex w-full items-center space-x-2">
                    <Input
                        type="text"
                        value={keyword}
                        placeholder="Nhập vào từ khóa muốn tìm kiếm"
                        className="rounded-[5px] w-[250px]"
                        onChange={(e) => setKeyword(e.target.value)}
                    />
                    <Button className="rounded cursor-pointer font-light bg-blue-400 h-[36px]">Tìm kiếm</Button>
                </div>
            </div>
        </form>
    )
}

export default memo(AppFilter)