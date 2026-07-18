<x-layout.mainlayout>

<div style="padding: 32px; box-sizing: border-box; width: 100%; margin: 0 auto; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 600; margin: 0; color: #18181b;">Users Directory</h2>
            <p style="font-size: 13px; color: #71717a; margin: 4px 0 0 0;">Manage your application's user accounts and administrative roles.</p>
        </div>
        <a href="#" style="background-color: #18181b; color: #ffffff; border: none; padding: 10px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-block; cursor: pointer;">
            + Add New User
        </a>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); width: 100%;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; table-layout: fixed; margin: 0;">
            
            <thead>
                <tr style="border-bottom: 1px solid #e5e5e5; background-color: #fafafa;">
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 70px;">ID</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 30%;">Full Name</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 40%;">Email Address</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; width: 130px;">Role</th>
                    <th style="padding: 14px 16px; color: #71717a; font-weight: 500; text-align: right; width: 120px;">Actions</th>
                </tr>
            </thead>
            
            <tbody>
                @isset($blogs)
                    @foreach($blogs as $blog)
                    <tr style="border-bottom: 1px solid #f4f4f5;">
                    
                    <td style="padding: 12px 16px; color: #71717a;">
                        <code style="font-family: monospace; background: #f4f4f5; padding: 2px 6px; border-radius: 4px; font-size: 13px;">
                            #{{ $blog->id }}
                        </code>
                    </td>

                    <td style="padding: 12px 16px; font-weight: 500; color: #18181b; word-break: break-word;">
                        <div style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                            {{ $blog->name }}
                        </div>
                    </td>

                    <td style="padding: 12px 16px; color: #52525b; word-break: break-all;">
                        <div style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                            {{ $blog->email }}
                        </div>
                    </td>

                    <td style="padding: 12px 16px;">
                        @if($blog->role === 'admin')
                            <span style="background-color: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; text-transform: capitalize; display: inline-block;">
                                admin
                            </span>
                        @else
                            <span style="background-color: #f3f4f6; color: #374151; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; text-transform: capitalize; display: inline-block;">
                                user
                            </span>
                        @endif
                    </td>

                    <td style="padding: 12px 16px; text-align: right; white-space: nowrap;">
                        <a href="#" style="color: #2563eb; text-decoration: none; font-size: 13px; font-weight: 500; margin-right: 12px;">Edit</a>
                        
                        <form action="#" method="POST" onsubmit="return confirm('Are you sure you want to remove this user?');" style="margin: 0; display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #dc2626; background: none; border: none; padding: 0; font-size: 13px; font-weight: 500; cursor: pointer; font-family: inherit;">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                    @endforeach
                @endisset
            </tbody>

        </table>
    </div>
</div>

</x-layout.mainlayout>