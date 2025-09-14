import { User, Podcast } from "lucide-react"

export type TSelectOptionItem = {
    label: string,
    value: string
}

export const perpage: string[] = ['20', '40', '60', '80', '100', '200', '500']

export const publish: TSelectOptionItem[] = [
    {
        label: 'Không hoạt động',
        value: '1'
    },
    {
        label: 'Hoạt động',
        value: '2'
    }
]

export interface IFilter {
    key: string,
    placeholder: string,
    options: TSelectOptionItem[],
    defaultValues?: string
}
export const filters: IFilter[] = [
    {
        key: 'perpage',
        placeholder: 'Chọn số bản ghi',
        options: perpage.map(item => ({
            label: `${item} bản ghi`,
            value: item
        })),
        defaultValues: '20'
    },
    {
        key: 'publish',
        placeholder: 'Chọn trạng thái',
        options: [
            {
                label: 'Chọn tất cả',
                value: '0'
            },
            ...publish
        ]
    }
]

export const initNav = [
    {
        title: "QL Thành Viên",
        url: "#",
        icon: User,
        isActive: true,
        items: [
            {
                title: "QL Nhóm Thành Viên",
                url: "/user_catalogues",
            },
            {
                title: "QL Thành Viên",
                url: "/users",
            }
        ],
    },
    {
        title: "QL Bài viết",
        url: "#",
        icon: Podcast,
        isActive: true,
        items: [
            {
                title: "QL Nhóm Bài viết",
                url: "/post_catalogues",
            },
            {
                title: "QL Bài viết",
                url: "/posts",
            }
        ],
    },
    {
        title: "QL Sản phẩm",
        url: "#",
        icon: User,
        isActive: true,
        items: [
            {
                title: "QL Nhóm Sản phẩm",
                url: "/product_catalogues",
            },
            {
                title: "QL Sản phẩm",
                url: "/products",
            }
        ],
    },
]

export const DEFAULT_URL = 'http://127.0.0.1:8000'
