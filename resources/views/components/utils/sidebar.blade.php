
    <aside style="width: 260px; background-color: #ffffff; border-right: 1px solid #e5e5e5; display: flex; flex-direction: column; padding: 24px 16px; box-sizing: border-box; position:relative; z-index: 10;">
        <div style="font-size: 18px; font-weight: 600; letter-spacing: -0.5px; margin-bottom: 40px; padding-left: 8px;">
            Dashboard
        </div>
        
        <nav style="display: flex; flex-direction: column; gap: 8px; ;">
            <a href="{{ route('posts.index') }}" style="display: flex; align-items: center; padding: 10px 12px; border-radius: 6px; background-color: #f4f4f5; color: #18181b; font-size: 14px; font-weight: 500; text-decoration: none;">
                <span style="margin-right: 10px;">📝</span>All Posts
            </a>
            <a href="{{ route('users.index') }}" style="display: flex; align-items: center; padding: 10px 12px; border-radius: 6px; color: #71717a; font-size: 14px; font-weight: 500; text-decoration: none; transition: background 0.2s;">
                <span style="margin-right: 10px;">👤</span> Users
            </a>
               <a href="{{ route('posts.mypost') }}" style="display: flex; align-items: center; padding: 10px 12px; border-radius: 6px; color: #71717a; font-size: 14px; font-weight: 500; text-decoration: none; transition: background 0.2s;">
                <span style="margin-right: 10px;">👤</span> My Posts
            </a>
        </nav>
    </aside>