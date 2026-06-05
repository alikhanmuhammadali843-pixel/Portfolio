<x-app-layout>
    <!-- Messages Show Page -->
    <div style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; width: 100%; margin: 0; padding: 0;">

        <div style="padding: 28px 32px 48px 32px; max-width: 100%;">

            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 32px;">
                <div>
                    <h1 style="font-size: clamp(24px, 5vw, 28px); font-weight: 600; color: #111827; margin: 0 0 6px 0;">Message Details</h1>
                    <p style="font-size: 14px; color: #6B7280; margin: 0;">View message from client.</p>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.messages.index') }}" style="display: flex; align-items: center; gap: 8px; background: white; color: #374151; padding: 10px 20px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 1px solid #E5E7EB;" onmouseover="this.style.background='#F9FAFB'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back
                    </a>
                </div>
            </div>

            <!-- Message Card -->
            <div style="background: white; border-radius: 24px; overflow: hidden; margin-bottom: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
                
                <!-- Header -->
                <div style="padding: 24px 32px; background: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                        <div>
                            <h2 style="font-size: 20px; font-weight: 600; color: #111827; margin: 0;">{{ $message->name }}</h2>
                            <p style="font-size: 13px; color: #6B7280; margin: 8px 0 0;">{{ $message->created_at->format('F d, Y \a\t h:i A') }}</p>
                        </div>
                        <div>
                            <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 8px 20px; background: #FEE2E2; color: #DC2626; border-radius: 40px; font-size: 13px; font-weight: 500; border: none; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#FECACA';" onmouseout="this.style.background='#FEE2E2';">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Sender Info -->
                <div style="padding: 24px 32px; border-bottom: 1px solid #E5E7EB;">
                    <div style="display: flex; flex-wrap: wrap; gap: 24px;">
                        <div>
                            <span style="font-size: 12px; color: #6B7280;">Email</span>
                            <div style="font-size: 15px; font-weight: 500; color: #111827; margin-top: 4px;">{{ $message->email }}</div>
                        </div>
                        <div>
                            <span style="font-size: 12px; color: #6B7280;">Message ID</span>
                            <div style="font-size: 15px; font-weight: 500; color: #111827; margin-top: 4px;">#{{ $message->id }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Message Content - Scrollable -->
                <div style="padding: 32px;">
                    <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin: 0 0 16px 0;">Message</h3>
                    <div style="background: #F9FAFB; border-radius: 16px; padding: 24px; border: 1px solid #F3F4F6; max-height: 400px; overflow-y: auto;">
                        <p style="font-size: 15px; color: #4B5563; line-height: 1.8; margin: 0; white-space: pre-wrap; word-wrap: break-word;">{{ $message->message }}</p>
                    </div>
                </div>
                
                <!-- Quick Reply with Gmail -->
                <div style="padding: 24px 32px 32px 32px; border-top: 1px solid #E5E7EB; background: #F9FAFB;">
                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($message->email) }}&su=Re%3A%20Your%20inquiry&body=Hello%20{{ urlencode($message->name) }}%2C%0A%0AThank%20you%20for%20your%20message.%20I%27ve%20reviewed%20it%20and%20will%20get%20back%20to%20you%20shortly.%0A%0ABest%20regards%2C%0AMuhammad%20Ali%20Khan" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; background: #EA4335; color: white; padding: 10px 24px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#c5221f'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#EA4335'; this.style.transform='translateY(0)';">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Reply via Gmail
                        </a>
                        <a href="mailto:{{ $message->email }}" style="display: inline-flex; align-items: center; gap: 8px; background: #F97316; color: white; padding: 10px 24px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#EA580C'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#F97316'; this.style.transform='translateY(0)';">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                Default Email Client
                            </a>
                    </div>
                    <p style="font-size: 12px; color: #9CA3AF; margin-top: 12px;">Click Gmail to compose in your browser, or use default email client.</p>
                </div>
            </div>
            
            <!-- Navigation Buttons -->
            <div style="display: flex; gap: 12px; justify-content: space-between; flex-wrap: wrap;">
                <a href="{{ route('admin.messages.index') }}" style="padding: 10px 24px; background: white; color: #374151; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid #E5E7EB;">← All Messages</a>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.messages.show', $previousMessage->id ?? $message->id) }}" style="padding: 10px 24px; background: white; color: #374151; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid #E5E7EB;">← Previous</a>
                    <a href="{{ route('admin.messages.show', $nextMessage->id ?? $message->id) }}" style="padding: 10px 24px; background: white; color: #374151; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid #E5E7EB;">Next →</a>
                </div>
            </div>
        </div>
        
        <!-- Responsive -->
        <style>
            @media (max-width: 768px) {
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 20px !important;
                }
                div[style*="padding: 24px 32px"] {
                    padding: 20px !important;
                }
                div[style*="padding: 32px"] {
                    padding: 20px !important;
                }
                div[style*="display: flex; gap: 12px; justify-content: space-between"] {
                    flex-direction: column;
                    gap: 12px;
                }
                div[style*="display: flex; gap: 16px"] {
                    flex-direction: column;
                }
                div[style*="display: flex; gap: 12px"] {
                    justify-content: flex-start;
                }
            }
            @media (max-width: 480px) {
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 16px !important;
                }
            }
        </style>
        
    </div>
</x-app-layout>