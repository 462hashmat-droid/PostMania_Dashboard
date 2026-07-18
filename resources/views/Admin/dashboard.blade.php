
<x-layout.mainlayout>

<main style="flex: 1; display: flex; flex-direction: column; overflow-y: auto;">
        
        <header style="height: 64px; background-color: #ffffff; border-bottom: 1px solid #e5e5e5; display: flex; align-items: center; justify-content: space-between; padding: 0 32px; box-sizing: border-box;">
            <h1 style="font-size: 16px; font-weight: 500; margin: 0;">Overview</h1>
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 14px; color: #71717a;">Alex Morgan</span>
                <div style="width: 32px; height: 32px; border-radius: 50%; background-color: #e4e4e7; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600;">AM</div>
            </div>
        </header>

        <div style="padding: 32px; box-sizing: border-box; max-width: 1200px; width: 100%; margin: 0 auto;">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 32px;">
                <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 8px; padding: 24px;">
                    <div style="font-size: 13px; color: #71717a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Posts</div>
                    <div style="font-size: 28px; font-weight: 600; color: #18181b;">1,248</div>
                </div>
                <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 8px; padding: 24px;">
                    <div style="font-size: 13px; color: #71717a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Active Users</div>
                    <div style="font-size: 28px; font-weight: 600; color: #18181b;">842</div>
                </div>
            </div>

            <div style="background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 8px; padding: 24px;">
                <h2 style="font-size: 16px; font-weight: 600; margin-top: 0; margin-bottom: 16px;">Recent Posts</h2>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                        <thead>
                            <tr style="border-bottom: 1px solid #e5e5e5;">
                                <th style="padding: 12px 8px; color: #71717a; font-weight: 500;">Title</th>
                                <th style="padding: 12px 8px; color: #71717a; font-weight: 500;">Author</th>
                                <th style="padding: 12px 8px; color: #71717a; font-weight: 500;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #f4f4f5;">
                                <td style="padding: 16px 8px; font-weight: 500;">Designing Minimal Interfaces</td>
                                <td style="padding: 16px 8px; color: #52525b;">Emma Watson</td>
                                <td style="padding: 16px 8px;"><span style="background-color: #ecfdf5; color: #065f46; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">Published</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f4f4f5;">
                                <td style="padding: 16px 8px; font-weight: 500;">The Future of CSS-in-JS</td>
                                <td style="padding: 16px 8px; color: #52525b;">Liam Neeson</td>
                                <td style="padding: 16px 8px;"><span style="background-color: #fffbeb; color: #92400e; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">Draft</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</x-layout.mainlayout>
