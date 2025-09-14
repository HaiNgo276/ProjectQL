import type { TColumn } from "@/interfaces/base.interface"
import type { JSX } from "react"
import {
    TableRow,
    Table,
    TableBody,
    TableHead,
    TableHeader,
    TableCell
} from "@/components/ui/table"
import { Input } from "./ui/input"

interface ICustomTableProps <T> {
    columns: TColumn[],
    data: T[],
    render: (item: T) => JSX.Element
}

const Customtable = <T, >({
    columns,
    data,
    render
}: ICustomTableProps<T>) => {
    return (
        <Table className="border rounded-[5px]">
            <TableHeader className="bg-gray-200">
                <TableRow>
                    {columns.map((col) => (
                        <TableHead key={col.key} className={col.className}>
                            {col.key === 'checkbox' ? <Input type="checkbox" className="size-4" /> : col.label}
                        </TableHead>
                    ))}
                </TableRow>
            </TableHeader>
            <TableBody>
                {   data.length === 0 ? (
                    <TableRow>
                        <TableCell colSpan={columns.length} className="text-center text-[12px] text-[#f00000]">
                            Không tìm thấy dữ liệu hợp lệ
                        </TableCell>
                    </TableRow>
                ) : (
                    data.map(item => render(item))
                )}
            </TableBody>
        </Table>
    )
}

export default Customtable