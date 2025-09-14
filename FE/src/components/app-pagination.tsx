
import {
  Pagination,
  PaginationContent,
  PaginationItem,
  PaginationLink,
  PaginationNext,
  PaginationPrevious,
} from "@/components/ui/pagination"
import type { TLink } from "@/interfaces/base.interface"
import { memo } from "react"

export interface IAppPaginationProps {
    links: TLink[],
    className?: string,
    from?: number,
    to?: number,
    total?: number,
    currentPage: number,
    onPageChange: (page: number) => void
}
const AppPagination = ({
    links,
    currentPage,
    onPageChange
}: IAppPaginationProps) => {


    if(!links || links.length === 0) return null

    const hanldeClick = (page: number) => {
        onPageChange(page)
    }

    const prevLink = links.find(link => link.label === '&laquo; Previous')
    const nextLink = links.find(link => link.label === 'Next &raquo;')

    const pageLink = links.filter(link => link.label !== '&laquo; Previous' && link.label !== 'Next &raquo;')

    return (
        <Pagination>
            <PaginationContent>
                {prevLink && (
                    <PaginationItem onClick={(e) => {
                        e.preventDefault()
                        if(prevLink.url){
                            hanldeClick(currentPage - 1)
                        }
                    }}>
                        <PaginationPrevious href="#" />
                    </PaginationItem>
                )}

                {pageLink.map((link, index) => (
                    <PaginationItem key={index}>
                        <PaginationLink 
                            onClick={(e) => {
                                e.preventDefault()
                                hanldeClick(parseInt(link.label))
                            }}
                            href="#"
                            isActive={link.active}
                        >{link.label}
                        </PaginationLink>
                    </PaginationItem>
                ))}
                
                {nextLink && (
                    <PaginationItem onClick={(e) => {
                        e.preventDefault()
                        if(nextLink.url){
                            hanldeClick(currentPage + 1)
                        }
                    }}>
                        <PaginationNext href="#" />
                    </PaginationItem>
                )}
            </PaginationContent>
        </Pagination>
    )
}

export default memo(AppPagination)