@if ($paginator->lastPage() > 1)
<nav class="pagination">
    <ul>
        <li class="{{ ($paginator->currentPage() == 1) ? ' disabled' : ' pagination-arrow' }}"><a
                href="{{ $paginator->url(1) }}"><i class="icon-material-outline-keyboard-arrow-left"></i></a></li>


        @for ($i = 1; $i <= $paginator->lastPage(); $i++)
            <li>
                <a href="{{ $paginator->url($i) }}"
                    class="{{ ($paginator->currentPage() == $i) ? ' current-page' : '' }}">{{ $i }}</a>
            </li>
            @endfor
            <li class="{{ ($paginator->currentPage() == $paginator->lastPage()) ? ' disabled' : 'pagination-arrow' }}">
                <a href="{{ $paginator->url($paginator->currentPage()+1) }}">
                    <i class="icon-material-outline-keyboard-arrow-right"></i>
                </a>
            </li>
    </ul>
</nav>


@endif
