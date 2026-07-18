<x-layout.mainlayout>

<div style="padding: 32px; box-sizing: border-box; max-width: 800px; width: 100%; margin: 0 auto; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    
    <div style="margin-bottom: 28px;">
        <a href="#" style="color: #71717a; text-decoration: none; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 12px;">
            ← Back to Posts
        </a>
        <h2 style="font-size: 20px; font-weight: 600; margin: 0; color: #18181b;">Create New Post</h2>
        <p style="font-size: 13px; color: #71717a; margin: 4px 0 0 0;">Fill in the details below to add a new post to your directory.</p>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); overflow: hidden;">
        
        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" style="margin: 0; padding: 28px; display: flex; flex-direction: column; gap: 24px;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label for="title" style="font-size: 13px; font-weight: 500; color: #3f3f46;">Post Title <span style="color: #dc2626;">*</span></label>
                <input type="text" id="title" name="title" placeholder="e.g. Building Modular Component Slots" required
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 14px; color: #18181b; outline: none; transition: border-color 0.15s;" />
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label for="description" style="font-size: 13px; font-weight: 500; color: #3f3f46;">Description <span style="color: #dc2626;">*</span></label>
                <textarea id="description" name="description" rows="6" placeholder="Write the main content of your post here..." required
                    style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 14px; color: #18181b; font-family: inherit; line-height: 1.5; resize: vertical; outline: none; transition: border-color 0.15s;"></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label for="user_id" style="font-size: 13px; font-weight: 500; color: #3f3f46;">Author / User ID <span style="color: #dc2626;">*</span></label>
                    <input type="number" id="user_id" name="user_id" value="{{ auth()->id() ?? '' }}" placeholder="e.g. 1" required
                        style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 14px; color: #18181b; outline: none;" />
                </div>

                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <label for="status" style="font-size: 13px; font-weight: 500; color: #3f3f46;">Publish Status <span style="color: #dc2626;">*</span></label>
                    <select id="status" name="status" required
                        style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 14px; color: #18181b; background-color: #ffffff; outline: none; cursor: pointer;">
                        <option value="draft" selected>Draft</option>
                        <option value="published">Published</option>
                    </select>
                </div>

            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label style="font-size: 13px; font-weight: 500; color: #3f3f46;">Cover Image <span style="font-weight: 400; color: #71717a;">(Optional)</span></label>
                
                <div style="border: 2px dashed #e5e5e5; border-radius: 8px; padding: 24px; text-align: center; background-color: #fafafa; transition: border-color 0.2s; position: relative;">
                    <span style="font-size: 24px; display: block; margin-bottom: 8px;">📁</span>
                    <span style="font-size: 13px; font-weight: 500; color: #2563eb; cursor: pointer; display: inline-block;">
                        Click to upload an image
                        <input type="file" id="image" name="image" accept="image/*" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;" />
                    </span>
                    <p style="font-size: 11px; color: #a1a1aa; margin: 6px 0 0 0;">PNG, JPG, or WEBP up to 5MB</p>
                </div>
            </div>

            <div style="border-top: 1px solid #f4f4f5; padding-top: 20px; margin-top: 8px; display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" style="background-color: transparent; color: #27272a; border: 1px solid #e4e4e7; padding: 10px 18px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background-color: #18181b; color: #ffffff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    Save Post
                </button>
            </div>

        </form>

    </div>
</div>

</x-layout.mainlayout>
