<x-layout.mainlayout>

<div style="padding: 32px; box-sizing: border-box; max-width: 1200px; width: 100%; margin: 0 auto; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 600; margin: 0; color: #18181b;">All Posts</h2>
            <p style="font-size: 13px; color: #71717a; margin: 4px 0 0 0;">Manage your directory of published and draft articles.</p>
        </div>
        <a href="{{ route('posts.create') }}" style="background-color: #18181b; color: #ffffff; border: none; padding: 10px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-block; cursor: pointer;">
            + Create New Post
        </a>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); width: 100%;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; table-layout: fixed;">
            
            <thead>
                <tr style="border-bottom: 1px solid #e5e5e5; background-color: #fafafa;">
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 70px;">Image</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 25%;">Title</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 45%;">Description</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 90px;">User ID</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 100px;">Status</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; text-align: right; width: 110px;">Actions</th>
                </tr>
            </thead>
            
            <tbody>
                @foreach($posts as $post)
                <tr style="border-bottom: 1px solid #f4f4f5;">
                    
                    <td style="padding: 12px 16px;">
                        @if($post->image)
                            <div style="width: 40px; height: 40px; border-radius: 6px; background-color: #e4e4e7; background-image: url('{{ asset($post->image) }}'); background-size: cover; background-position: center;">
                            </div>
                        @else
                            <div style="width: 40px; height: 40px; border-radius: 6px; background-color: #f4f4f5; border: 1px dashed #e5e5e5; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #a1a1aa;">
                                None
                            </div>
                        @endif
                    </td>

                    <td style="padding: 12px 16px; font-weight: 500; color: #18181b; word-break: break-word;">
                        <div style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                            {{ $post->title }}
                        </div>
                    </td>

                    <td style="padding: 12px 16px; color: #52525b; word-break: break-word;">
                        <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.5;">
                            {{ $post->description }}
                        </div>
                    </td>

                    <td style="padding: 12px 16px; color: #71717a;">
                        <code style="font-family: monospace; background: #f4f4f5; padding: 2px 6px; border-radius: 4px; font-size: 13px;">
                            #{{ $post->user_id }}
                        </code>
                    </td>

                    <td style="padding: 12px 16px;">
                        @if($post->status === 'published')
                            <span style="background-color: #ecfdf5; color: #065f46; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; display: inline-block;">
                                Published
                            </span>
                        @else
                            <span style="background-color: #f3f4f6; color: #374151; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; display: inline-block;">
                                Draft
                            </span>
                        @endif
                    </td>

                    <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                        <a href="{{ route('posts.edit', $post->id) }}" style="color: #2563eb; text-decoration: none; font-size: 13px; font-weight: 500; margin-right: 12px;">Edit</a>
                        
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" style="margin: 0; display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #dc2626; background: none; border: none; padding: 0; font-size: 13px; font-weight: 500; cursor: pointer; font-family: inherit;">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

</x-layout.mainlayout>