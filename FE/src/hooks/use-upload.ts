import type { IUploadedFile } from "@/components/app-album"
import { privateApi } from "@/config/axios"
import { useMutation } from "@tanstack/react-query"
import { useState } from "react"
import type { AxiosProgressEvent } from "axios"
import type { IApiOk } from "@/interfaces/base.interface"
interface IUseUploadProps {
    onSuccess?: (file: IUploadedFile) => void,
    onError?: (error: string, filedId: string) => void,
    onProgress?: (progress: number, filedId: string) => void,
}

interface IUploadedResponse {
    id: string,
    url: string
}

interface IUploadRequest {
    file: File,
    fileId: string,
    sessionId: string
}

export const useUpload = (options: IUseUploadProps) => {
    const [uploadingFiles, setUploadingFiles] = useState<Map<string, IUploadedFile>>(new Map())

    const uploadMutation = useMutation<IApiOk<IUploadedResponse>, Error, IUploadRequest>({
        mutationFn: async ({file, fileId, sessionId}: IUploadRequest): Promise<IApiOk<IUploadedResponse>> => {
            const formData = new FormData()
            formData.append('file', file)
            formData.append('sessionId', sessionId)

            try {
                const response = await privateApi.post('v1/upload-temp', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    },
                    onUploadProgress: (progressEvent: AxiosProgressEvent) => {
                        if(progressEvent.total){
                            const progress = Math.round((progressEvent.loaded * 100) / progressEvent.total)

                            setUploadingFiles(prev => {
                                const newMap = new Map(prev)
                                const existingFile = newMap.get(fileId)
                                if(existingFile){
                                    newMap.set(fileId, {...existingFile, progress})
                                    options.onProgress?.(progress, fileId)
                                }
                                return newMap
                            })
                        }
                    }
                })

                if(response.data){
                    return response.data.data
                }else{
                    throw new Error('Có vấn đề xảy ra trong quá trình upload hình ảnh. Hãy thử lại sau')
                }

                
            } catch (error) {
                console.error(error);
                if(error instanceof Error){
                    throw new Error(error.message)
                }
                throw new Error('Có vấn đề xảy ra')
            }
            
        }, 
        onSuccess: (data, variables) => {
            const responseData = data as unknown as IUploadedResponse

            setUploadingFiles(prev => {
                const newMap = new Map(prev)
                const existingFile = newMap.get(variables.fileId)
                if(existingFile) {
                    const successFile = {
                        ...existingFile,
                        status: 'success' as const,
                        progress: 100,
                        url: responseData.url
                    }
                    newMap.set(variables.fileId, successFile)
                }
                return newMap
            })
        },
        onError: (error, variables) => {
            setUploadingFiles(prev => {
                const newMap = new Map(prev)
                const existingFile = newMap.get(variables.fileId)
                if(existingFile) {
                    const successFile = {
                        ...existingFile,
                        status: 'error' as const,
                        error: error.message
                    }
                    newMap.set(variables.fileId, successFile)
                }
                return newMap
            })
        }
    })

    const uploadFiles = (files: FileList, sessionId: string) => {
        const fileArray = Array.from(files)

        fileArray.forEach(file => {
            const fileId = `${Date.now()}-${Math.random().toString(36).substring(2, 9)}`
            const uploadFile: IUploadedFile = {
                id: fileId,
                url: URL.createObjectURL(file),
                originalName: file.name,
                size: file.size,
                progress: 0,
                status: 'uploading'
            }
            setUploadingFiles(prev => new Map(prev.set(fileId, uploadFile)))
            uploadMutation.mutate({file, fileId, sessionId})
        })
    }

    const getAllUploadingFiles = () => {
        return Array.from(uploadingFiles.values())
    }

    const removeUploadedFile = (fileId: string) => {
        setUploadingFiles(prev => {
            const newMap = new Map(prev)
            const file = newMap.get(fileId)
            if(file && file.url.startsWith('blog:')) {
                URL.revokeObjectURL(file.url)
            }
            newMap.delete(fileId)
            return newMap
        })
    }

    return {
        uploadFiles,
        uploadingFiles: getAllUploadingFiles(),
        isUploading: uploadMutation.isPending,
        removeUploadedFile
        
    }
        
}