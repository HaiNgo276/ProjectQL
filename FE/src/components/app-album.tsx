import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from "@/components/ui/card"
import { memo, useCallback, useEffect, useMemo, useRef } from "react"
import { Progress } from "./ui/progress"
import { AlertCircle, CheckCircle, Trash } from "lucide-react" 
import type { IAlbum } from "@/interfaces/base.interface"
import { useUpload } from "@/hooks/use-upload"
import { useFormContext } from "react-hook-form"

const BASE_UPLOAD_URL = 'http://127.0.0.1:8000/storage'

export interface IUploadedFile {
    id: string,
    url: string,
    originalName: string,
    size: number,
    progress: number,
    status: 'uploading' | 'success' | 'error',
    errors?: string
}

const Image = memo(({
    file,
    index,
    onRemove
}: {
    file: IUploadedFile,
    index: number,
    onRemove: () => void
}) => {

    const isUploading = file.status === 'uploading'
    const isSuccess = file.status === 'success'
    const isError = file.status === 'error'
    
    return (
        <div className="w-full h-[130px] relative cursor-pointer border shadow rounded-[5px] overflow-hidden group">
            <img 
                src={file.url} 
                alt={`Upload ${index + 1}`}
                className={`object-cover size-full transition-opacity duration-300 ${isUploading ? 'opacity-30' : 'opacity-100'}`} 
            />
            {isUploading && (
                <div className="absolute inset-0 flex flex-col items-center justify-center">
                    <div className="w-3/4 mb-2">
                        <Progress value={file.progress} className="h-2 bg-gray-200"/>
                    </div>
                </div>
            )}
            {isError && (
                <div className="absolute inset-0 bg-red-50 opacity-50 flex flex-col items-center justify-center">
                    <AlertCircle className="text-white size-6 mb-[10px]"/>
                    <span className="text-white text-xs text-center px-2">Upload Failed</span>
                </div>
            )}
            {isSuccess && (
                <div className="absolute top-2 left-2">
                    <CheckCircle className="text-white size-5 bg-green-400 rounded-full"/>
                </div>
            )}

            <button 
                type="button"
                onClick={(e) => {
                    e.preventDefault()
                    onRemove()
                }}
                className="absolute top-[5px] right-[5px] rounded-[3px] shadow bg-red-500 hover:bg-red-600 text-white p-1 transition-colors cursor-pointer">
                <Trash className="size-4"/>

            </button>

        </div>
    )
})

export interface IAppAlbumProps {
    name: string
    data: IAlbum[] | null
    sessionId?: string
}
const AppAlbum = ({
    name,
    data,
    sessionId = `session-${Date.now()}-${Math.random().toString().substring(2, 9)}`
} : IAppAlbumProps ) => {

    const { setValue } = useFormContext()
    const fileInputRef = useRef<HTMLInputElement>(null)
    const { uploadFiles, uploadingFiles, removeUploadedFile } = useUpload({
        onSuccess: (file: IUploadedFile) => {
            console.log(file)
        },
        onError: (error: string, fileId: string) => {
            console.error('Upload Faild: ', error, fileId)
        }
    })

    const allImages: IUploadedFile[] = useMemo(() => {
        const existingImages = (data ?? []).map(item => ({
            id: `${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
            url: item.fullPath,
            originalName: item.path,
            size: 0,
            progress: 0,
            status: 'success'
        }))
        return [...existingImages, ...uploadingFiles] as unknown as IUploadedFile[]
    }, [data, uploadingFiles])

    const handleFileChange = async (files: FileList | null) => {
        if(!files || !files.length ) return
        
        const validFiles: File[] = []
        Array.from(files).forEach(file => {
            if(!file.type.startsWith('image/')){
                console.error(`File ${file.name} không phải là ảnh`)
                return
            }
            if(file.size > 5 * 1024 * 1024){
                console.error(`File ${file.name} vượt quá dung lượng 5MB cho phép`)
            }
            validFiles.push(file)
        })
        if(validFiles.length === 0 ) return
        const dataTransfer = new DataTransfer()
        validFiles.forEach(file => dataTransfer.items.add(file))

        await uploadFiles(dataTransfer.files, sessionId)
        if(fileInputRef.current) {
            fileInputRef.current.value = ''
        }
    }

    const handleRemoveFile = useCallback((filedId: string) => {
       removeUploadedFile(filedId)
    }, [removeUploadedFile])

    const hasImages = useMemo(() => allImages.length > 0, [allImages])


    useEffect(() => {
        if(allImages.length > 0) {
            const albumData = allImages.map(item => ({
                path: item.url.replace(BASE_UPLOAD_URL, '')
            }))
            setValue(name, albumData)
        }
    }, [allImages, setValue, name])
    return (
        <Card className="rounded-[5px] pt-[10px] mb-[20px]">
            <CardHeader className="border-b pb-[10px] custom-padding">
                <CardTitle className="uppercase font-normal">
                    <div className="flex items-center justify-between">
                        <span>Album Ảnh</span>
                        <span className="text-blue-600 text-[12px] cursor-pointer" onClick={() => fileInputRef.current?.click()}>Chọn Hình Ảnh</span>
                    </div>
                </CardTitle>
            </CardHeader>
            <CardContent className="px-[15px]">
                <input 
                    type="file"
                    accept="image/*"
                    multiple
                    className="hidden"
                    ref={fileInputRef}
                    onChange={(e) => handleFileChange(e.target.files)}
                />
                <div className="border border-dashed border-gray-300 rounded-[5px] p-[10px] text-center">
                    {!hasImages ? (
                        <div onClick={() => fileInputRef.current?.click()} className="flex flex-col items-center justify-center cursor-pointer">
                            <svg className="size-[80px] fill-[#d3dbe2]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><path d="M80 57.6l-4-18.7v-23.9c0-1.1-.9-2-2-2h-3.5l-1.1-5.4c-.3-1.1-1.4-1.8-2.4-1.6l-32.6 7h-27.4c-1.1 0-2 .9-2 2v4.3l-3.4.7c-1.1.2-1.8 1.3-1.5 2.4l5 23.4v20.2c0 1.1.9 2 2 2h2.7l.9 4.4c.2.9 1 1.6 2 1.6h.4l27.9-6h33c1.1 0 2-.9 2-2v-5.5l2.4-.5c1.1-.2 1.8-1.3 1.6-2.4zm-75-21.5l-3-14.1 3-.6v14.7zm62.4-28.1l1.1 5h-24.5l23.4-5zm-54.8 64l-.8-4h19.6l-18.8 4zm37.7-6h-43.3v-51h67v51h-23.7zm25.7-7.5v-9.9l2 9.4-2 .5zm-52-21.5c-2.8 0-5-2.2-5-5s2.2-5 5-5 5 2.2 5 5-2.2 5-5 5zm0-8c-1.7 0-3 1.3-3 3s1.3 3 3 3 3-1.3 3-3-1.3-3-3-3zm-13-10v43h59v-43h-59zm57 2v24.1l-12.8-12.8c-3-3-7.9-3-11 0l-13.3 13.2-.1-.1c-1.1-1.1-2.5-1.7-4.1-1.7-1.5 0-3 .6-4.1 1.7l-9.6 9.8v-34.2h55zm-55 39v-2l11.1-11.2c1.4-1.4 3.9-1.4 5.3 0l9.7 9.7c-5.2 1.3-9 2.4-9.4 2.5l-3.7 1h-13zm55 0h-34.2c7.1-2 23.2-5.9 33-5.9l1.2-.1v6zm-1.3-7.9c-7.2 0-17.4 2-25.3 3.9l-9.1-9.1 13.3-13.3c2.2-2.2 5.9-2.2 8.1 0l14.3 14.3v4.1l-1.3.1z"></path></svg>
                            <p className="text-gray-500 text-sm">
                                Sử dụng nút chọn hình ảnh hoặc click vào đây để thêm hình ảnh vào Album
                            </p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-8 gap-4">
                            {allImages.map((file, index) => <Image key={index} file={file} index={index} onRemove={() => handleRemoveFile(file.id)}/>)}
                        </div>
                    )}
                </div>
            </CardContent>
        </Card> 
    )
}
export default AppAlbum