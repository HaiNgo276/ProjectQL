import {
    Card,
    CardDescription,
    CardContent,
    CardHeader,
    CardTitle,
    CardFooter,
} from "@/components/ui/card";
import type { IConfigModule } from "@/interfaces/base.interface";
import usePage from "@/hooks/use-page";
import {
    TableRow,
    TableCell
} from "@/components/ui/table"
import { Input } from "@/components/ui/input";
import type { IUserCatalogue } from "@/interfaces/user.interface";
import  React from "react";
import { Link } from "react-router-dom";
import { Button } from "@/components/ui/button";
import { Edit, Trash2, PlusCircle } from "lucide-react";
import { Switch } from "@/components/ui/switch";
import Customtable from "@/components/custom-table";
import AppFilter from "@/components/app-filter";
import { filters } from "@/config/constant";
import { isSuccessResponse } from "@/utils/helper";
import AppPagination from "@/components/app-pagination"
import AppDeleteConfirm from "@/components/app-delete-confirm";

const module: string = 'user_catalogues'
const initConfig: IConfigModule<IUserCatalogue> = {
    endpoint: `v1/${module}`,
    createLink: `/${module}/create`,
    editLink: `/${module}/edit`,
    deleteLink: `${module}/delete/`,
    description: `Quản lý thông tin danh sách nhóm thành viên`,
    title: `Quản lý nhóm thành viên`,
    columns: [
        {key: 'checkbox', label: '', className: 'w-[60px]'},
        {key: 'id', label: 'ID', className: 'w-[100px]'},
        {key: 'name', label: 'Tên nhóm', className: 'w-[30%]'},
        {key: 'canonical', label: 'Từ khóa', className: 'w-[80px]'},
        {key: 'usersCount', label: 'Số thành viên', className: 'w-[100px] text-center'},
        {key: 'publish', label: 'Trạng thái', className: 'w-[120px] text-center'},
        {key: 'action', label: 'Thao tác', className: 'w-[120px] text-center'},
    ],
    fields: ['publish'],
    filters:[...filters]
}
const TableRowComponent = React.memo(({
    item,
    switchStates,
    onSwitchChange,
    onDeleteConfirm
}: {
    item: IUserCatalogue,
    switchStates: Record<string, Record<number, boolean>>,
    onSwitchChange: (id: number, currentValue: number, field: string) => void,
    onDeleteConfirm: (id: number) => void
}) => (
    <TableRow>
        <TableCell>
            <Input type="checkbox" className="size-4"/>
        </TableCell>
        <TableCell>{item.id}</TableCell>
        <TableCell>{item.name}</TableCell>
        <TableCell>{item.canonical}</TableCell>
        <TableCell className="text-center">{item.usersCount}</TableCell>
        <TableCell className="text-center">
            <Switch 
                className="cursor-pointer"
                checked={switchStates.publish?.[item.id] ?? (item.publish === 2)}
                onCheckedChange={() => {
                    onSwitchChange(item.id, item.publish, 'publish')
                }}
            />
        </TableCell>
        <TableCell>
            <div className="flex justify-center space-x-1">
                <Link to={`${initConfig.editLink}/${item.id}`}>
                    <Button type="button" className="size-7 p-0 bg-[#0088FF] rounded-[5px]">
                        <Edit/>
                    </Button>
                </Link>
                <AppDeleteConfirm
                    recordId={item.id}
                    onDelete={onDeleteConfirm}
                >
                    <div className="size-7 bg-[#ed5565] rounded-[5px] flex items-center justify-center cursor-pointer">
                        <Trash2 className="text-white w-4 h-4" />
                    </div>

                </AppDeleteConfirm>
            </div>
        </TableCell>
    </TableRow>
), (prevProps, nextProps) => {
    const doRender = (
        prevProps.item.id === nextProps.item.id &&
        prevProps.switchStates === nextProps.switchStates &&
        prevProps.onSwitchChange === nextProps.onSwitchChange
    )
    return doRender
})

const UserCatalogueIndex = () => {

    const { 
        config, 
        tableItems, 
        switchStates,
        records,
        handleSwitchChange,
        handleFilterChange,
        handlePageChange,
        handleDelete
    } = usePage<IUserCatalogue>({ initConfig })


    return (
        <>
            <div className="dashboard-container">
                <div className="flex flex-1 flex-col gap-4 p-4 bg-[#f3f3f3] pt-[20px]" data-slot="container">
                    <Card className="rounded-[5px]">
                        <CardHeader className="border-b">
                            <CardTitle>{config.title}</CardTitle>
                            <CardDescription>{config.description}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="flex items-center justify-between mb-[10px]">
                                <AppFilter
                                    filters={config.filters}
                                    onFilterChange={handleFilterChange}
                                />
                                <Link to={config.createLink}>
                                    <Button className="rounded-[5px] shadow cursor-pointer bg-[#ed5565]">
                                        <PlusCircle/>
                                        Thêm bản ghi mới
                                    </Button>
                                </Link>
                            </div>

                            <Customtable
                                columns = {config.columns}
                                data = {tableItems}
                                render={ (item: IUserCatalogue) => (
                                    <TableRowComponent
                                        key={item.id}
                                        item={item}
                                        switchStates={switchStates}
                                        onSwitchChange={handleSwitchChange}
                                        onDeleteConfirm={handleDelete}
                                    />
                                ) }
                            />
                        </CardContent>
                        <CardFooter>
                            {isSuccessResponse(records) && 'links' in records.data && (
                                <AppPagination
                                    links={records.data.links}
                                    currentPage={records.data.current_page}
                                    onPageChange={handlePageChange}
                                />
                            )}
                        </CardFooter>
                    </Card>
                </div>
            </div>
        </>
    )
}
export default UserCatalogueIndex