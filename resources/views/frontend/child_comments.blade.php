<ul>


    <li>
        <div class="avatar"><img src="{{url('frontend_assets/images/user-avatar-placeholder.png')}}" alt="">
        </div>
        <div class="comment-content">
            <div class="arrow-comment"></div>
            <div class="comment-by"> {{$child_comment->user->first_name}} {{$child_comment->user->last_name}}<span
                    class="date">{{$child_comment->comment_date}}</span>
                <a onclick="addComment(this);" data-comment_id="{{$item->id}}" data-blog_id="{{$item->blog_id}}"
                    class="reply"><i class="fa fa-reply"></i>
                    Reply</a>
            </div>
            <p>{{$child_comment->comment_txt}}.</p>
        </div>

        @if ($child_comment->childrenRecursive)
        <ul>
            @forelse ($child_comment->childrenRecursive as $childComment)
            @include('frontend.child_comments', ['child_comment' => $childComment])
            @empty

            @endforelse
        </ul>
        @endif
    </li>

</ul>
