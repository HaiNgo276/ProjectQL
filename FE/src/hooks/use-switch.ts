import { useEffect, useMemo, useState, useCallback} from "react"
import {debounce} from 'lodash'
import useApi from "./use-api"
import { useQueryClient } from "@tanstack/react-query"

interface IUseSwitchProps <T>{
    items: T[] | undefined,
    fields: (keyof T)[],
    endpoint: string,
    activeValue?: number
}

type TSwitchStates = Record<string, Record<number, boolean>>

const useSwitch = <T extends {id: number}>({
    items,
    fields,
    endpoint,
    activeValue = 2
}: IUseSwitchProps<T>) => {
    
    const api = useApi()
    const debounceFr = useMemo(() => debounce((callback: () => void) => callback(), 300), [])
    const patchUpdate = api.usePatch<T, Record<string, number>>(endpoint)
    const queryClient = useQueryClient()

    const initialSwitchStates = useMemo(() => {
        if(!items || !items.length) return {}

        return fields.reduce((acc, field) => {
            acc[field as string] = items.reduce((fieldAcc, item) => {
                const status = item[field] as unknown as number
                fieldAcc[item.id] = status === activeValue
                return fieldAcc
            }, {} as Record<number, boolean>)
            return acc
        }, {} as TSwitchStates)

    }, [items, fields, activeValue])

    const [switchStates, setSwitchStates] = useState<TSwitchStates>(initialSwitchStates)

    useEffect(() => {
        setSwitchStates(prev => {
            const hasChange = fields.some(field => 
                items?.some((item: T) => {
                    const prevValue = prev[field as string]?.[item.id]
                    const newValue = initialSwitchStates[field as string][item.id]
                    return prevValue !== newValue
                })
            )
            return hasChange ? initialSwitchStates : prev
        })
    }, [initialSwitchStates, fields, items])

    const handleSwitchChange = useCallback((id: number, currentValue: number, field: string) => {
        setSwitchStates(prev => {
            const newValue = currentValue === activeValue ? 1 : activeValue
            const previousSwitchStates = {...prev[field]}
            const newFieldState = {...prev[field], [id]: newValue === activeValue}
            const newState = {...prev, [field]: newFieldState}
            
            debounceFr(() => {
                patchUpdate.mutate({
                    id: id,
                    payload: { [field]: newValue }
                },
                {
                    onSuccess: (response: {status: boolean}) =>{
                        if(!response.status){
                            setSwitchStates((prev) => ({
                                ...prev,
                                [field]: previousSwitchStates
                            }))
                        }
                        if(endpoint){
                            queryClient.refetchQueries({queryKey: [endpoint]})
                        }
                    },
                    onError: () => {
                        setSwitchStates((prev) => ({
                            ...prev,
                            [field]: previousSwitchStates
                        }))
                        if(endpoint){
                            queryClient.refetchQueries({queryKey: [endpoint]})
                        }
                    }
                }
            )
            })
            return newState

        })

        
    }, [patchUpdate, activeValue, debounceFr, endpoint, queryClient])


    useEffect(() => {
        return () => {
            debounceFr.cancel()
        }
    }, [debounceFr])

    return {
        switchStates,
        setSwitchStates,
        handleSwitchChange
    }
}

export default useSwitch