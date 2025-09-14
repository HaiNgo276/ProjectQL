import { memo } from "react";
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from "@/components/ui/alert-dialog"


export interface IAppDeleteConfirmProps {
    recordId: number,
    children: React.ReactNode,
    onDelete: (id: number) => void
}
const AppDeleteConfirm = ({
    recordId,
    children,
    onDelete
}: IAppDeleteConfirmProps) => {

   return (
        <AlertDialog>
            <AlertDialogTrigger>
                {children}
            </AlertDialogTrigger>
            <AlertDialogContent>
                <AlertDialogHeader>
                <AlertDialogTitle>Bạn có chắc chắn muốn thực hiện thao tác này</AlertDialogTitle>
                <AlertDialogDescription>
                    Thao tác này là không thể đảo ngược? Bạn chắc chắn muốn xóa?
                </AlertDialogDescription>
                </AlertDialogHeader>
                <AlertDialogFooter>
                    <AlertDialogCancel className="cursor-pointer" >Hủy Bỏ</AlertDialogCancel>
                    <AlertDialogAction
                        className="cursor-pointer" 
                        onClick={() => onDelete(recordId)}
                    >Xác nhận</AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
   )

}

export default memo(AppDeleteConfirm)
