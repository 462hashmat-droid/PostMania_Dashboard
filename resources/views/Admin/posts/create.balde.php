<!-- <x-layout.mainlayout>

<div style="padding: 24px; box-sizing: border-box; width: 100%; max-width: 680px; margin: 0 auto; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
    
    <div style="margin-bottom: 20px; width: 100%;">
        <a href="#" style="color: #71717a; text-decoration: none; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 8px;">
            ← Back to Posts
        </a>
        <h2 style="font-size: 18px; font-weight: 600; margin: 0; color: #18181b;">Create New Post</h2>
        <p style="font-size: 13px; color: #71717a; margin: 2px 0 0 0;">Fill out the structured fields below to save your entry.</p>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.02); overflow: hidden; width: 100%; box-sizing: border-box;">
        
        <form action="#" method="POST" enctype="multipart/form-data" style="margin: 0; width: 50%;">
            @csrf

            <table style="width: 50%; border-collapse: collapse; text-align: left; table-layout: fixed; margin: 0;">
                <tbody>
                    
                    <tr style="border-bottom: 1px solid #f4f4f5;">
                        <td style="padding: 14px 16px; width: 28%; background-color: #fafafa; vertical-align: top; box-sizing: border-box;">
                            <label for="title" style="font-size: 13px; font-weight: 600; color: #3f3f46; display: block; margin-top: 4px;">
                                Post Title <span style="color: #dc2626;">*</span>
                            </label>
                            <span style="font-size: 11px; color: #71717a; display: block; margin-top: 1px;">The article title.</span>
                        </td>
                        <td style="padding: 14px 16px; width: 72%; box-sizing: border-box;">
                            <input type="text" id="title" name="title" placeholder="e.g. Building Modular Component Slots" required
                                style="width: 100%; box-sizing: border-box; padding: 8px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 13px; color: #18181b; outline: none;" />
                        </td>
                    </tr>

                    <tr style="border-bottom: 1px solid #f4f4f5;">
                        <td style="padding: 14px 16px; background-color: #fafafa; vertical-align: top; box-sizing: border-box;">
                            <label for="description" style="font-size: 13px; font-weight: 600; color: #3f3f46; display: block; margin-top: 4px;">
                                Description <span style="color: #dc2626;">*</span>
                            </label>
                            <span style="font-size: 11px; color: #71717a; display: block; margin-top: 1px;">Body contents.</span>
                        </td>
                        <td style="padding: 14px 16px; box-sizing: border-box;">
                            <textarea id="description" name="description" rows="5" placeholder="Write the main content of your post here..." required
                                style="width: 100%; box-sizing: border-box; padding: 8px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 13px; color: #18181b; font-family: inherit; line-height: 1.5; resize: vertical; outline: none;"></textarea>
                        </td>
                    </tr>

                    <tr style="border-bottom: 1px solid #f4f4f5;">
                        <td style="padding: 14px 16px; background-color: #fafafa; vertical-align: top; box-sizing: border-box;">
                            <label for="user_id" style="font-size: 13px; font-weight: 600; color: #3f3f46; display: block; margin-top: 4px;">
                                Author ID <span style="color: #dc2626;">*</span>
                            </label>
                            <span style="font-size: 11px; color: #71717a; display: block; margin-top: 1px;">User reference token.</span>
                        </td>
                        <td style="padding: 14px 16px; box-sizing: border-box;">
                            <input type="number" id="user_id" name="user_id" value="{{ auth()->id() ?? '' }}" placeholder="e.g. 1" required
                                style="width: 100%; max-width: 160px; box-sizing: border-box; padding: 8px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 13px; color: #18181b; outline: none;" />
                        </td>
                    </tr>

                    <tr style="border-bottom: 1px solid #f4f4f5;">
                        <td style="padding: 14px 16px; background-color: #fafafa; vertical-align: top; box-sizing: border-box;">
                            <label for="status" style="font-size: 13px; font-weight: 600; color: #3f3f46; display: block; margin-top: 4px;">
                                Publish Status <span style="color: #dc2626;">*</span>
                            </label>
                            <span style="font-size: 11px; color: #71717a; display: block; margin-top: 1px;">Visibility control.</span>
                        </td>
                        <td style="padding: 14px 16px; box-sizing: border-box;">
                            <select id="status" name="status" required
                                style="width: 100%; max-width: 160px; box-sizing: border-box; padding: 8px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 13px; color: #18181b; background-color: #ffffff; outline: none; cursor: pointer;">
                                <option value="draft" selected>Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </td>
                    </tr>

                    <tr style="border-bottom: 1px solid #f4f4f5;">
                        <td style="padding: 14px 16px; background-color: #fafafa; vertical-align: top; box-sizing: border-box;">
                            <label style="font-size: 13px; font-weight: 600; color: #3f3f46; display: block; margin-top: 4px;">
                                Cover Image
                            </label>
                            <span style="font-size: 11px; color: #71717a; display: block; margin-top: 1px;">Optional media file.</span>
                        </td>
                        <td style="padding: 14px 16px; box-sizing: border-box;">
                            <div style="border: 1.5px dashed #d4d4d8; border-radius: 6px; padding: 14px; text-align: center; background-color: #fafafa; position: relative; width: 100%; box-sizing: border-box;">
                                <span style="font-size: 16px; display: block; margin-bottom: 2px;">📁</span>
                                <span style="font-size: 12px; font-weight: 500; color: #2563eb; cursor: pointer; display: inline-block;">
                                    Click to attach file
                                    <input type="file" id="image" name="image" accept="image/*" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;" />
                                </span>
                                <p style="font-size: 11px; color: #a1a1aa; margin: 2px 0 0 0;">Images up to 5MB</p>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>

            <div style="padding: 12px 16px; background-color: #fafafa; display: flex; justify-content: flex-end; gap: 8px; border-top: 1px solid #e5e5e5; width: 100%; box-sizing: border-box;">
                <button type="button" style="background-color: #ffffff; color: #27272a; border: 1px solid #e4e4e7; padding: 8px 14px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background-color: #18181b; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    Save Post Record
                </button>
            </div>

        </form>

    </div>
</div>

</x-layout.mainlayout> -->