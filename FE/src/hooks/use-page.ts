import type { IConfigModule } from "@/interfaces/base.interface"
import useApi from "./use-api"
import { useCallback, useEffect, useMemo, useState } from "react"
import useSwitch from "./use-switch"
import { useSearchParams } from "react-router"
import { useQueryClient } from "@tanstack/react-query"

export interface IUsePage<T>{
    initConfig: IConfigModule<T>
}
const usePage = <T extends {id: number}>({
    initConfig
}: IUsePage<T>) => {
    const api = useApi()
    const queryClient = useQueryClient()
    const [searchParams, setSearchParams] = useSearchParams()
    const [queryParams, setQueryParams] = useState<Record<string, string>>(() => {
        const params: Record<string, string> = {
            page: searchParams.get('page') || '1',
            keyword: searchParams.get('keyword') || ''
        }
        initConfig.filters.forEach(filter => {
            const value = searchParams.get(filter.key)
            if(value) {
                params[filter.key] = value
            }
        })
        return params
    })
    const deleteMutation = api.useDelete(initConfig.endpoint)
    const {data: records} = api.usePaginate<T>(initConfig.endpoint,queryParams)

    const tableItems = useMemo(() => {
        if(records && records.data && 'data' in records.data){
            return records.data.data as unknown as T[]
        }
        return [] as T[]
    }, [records])
        
    const { switchStates, handleSwitchChange} = useSwitch<T>({
        items: tableItems,
        fields: initConfig.fields,
        endpoint: initConfig.endpoint
    })

    const handleFilterChange = useCallback((filters: Record<string, string>) => {
        setQueryParams(prev => ({
            ...prev,
            ...filters,
            page: '1'

        }))

    }, [])

    const handlePageChange = useCallback((page: number) => {
        setQueryParams(prev => ({
            ...prev,
            page: page.toString()
        }))
    }, [setQueryParams])

    const handleDelete = useCallback((id: number) => {
        deleteMutation.mutate(id, {
            onSuccess: () => {
                queryClient.refetchQueries({queryKey: [initConfig.endpoint]})
            }
        })
    }, [deleteMutation, queryClient, initConfig])

    useEffect(() => {
       setSearchParams(queryParams)

    }, [queryParams, setSearchParams])

    return {
        config: initConfig,
        tableItems,
        switchStates,
        records,
        searchParams,
        handleSwitchChange,
        handleFilterChange,
        handlePageChange,
        handleDelete
    }
}
export default usePage