<x-app-layout>
    <!-- Testimonials Edit Page - Full Width -->
    <div style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; width: 100%; margin: 0; padding: 0;">

        <div style="padding: 28px 32px 48px 32px; max-width: 100%;">

            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 32px;">
                <div>
                    <h1 style="font-size: clamp(24px, 5vw, 28px); font-weight: 600; color: #111827; margin: 0 0 6px 0;">Edit Testimonial</h1>
                    <p style="font-size: 14px; color: #6B7280; margin: 0;">Update client feedback and manage visibility.</p>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.testimonials.index') }}" style="display: flex; align-items: center; gap: 8px; background: white; color: #374151; padding: 10px 20px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 1px solid #E5E7EB;" onmouseover="this.style.background='#F9FAFB'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Testimonials
                    </a>
                </div>
            </div>

            <!-- Display Success/Error Messages -->
            @if(session('success'))
                <div style="background: #ECFDF5; border: 1px solid #10B981; border-radius: 16px; padding: 16px 20px; margin-bottom: 24px;">
                    <p style="color: #065F46; font-size: 14px; margin: 0;">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div style="background: #FEF3F2; border: 1px solid #EF4444; border-radius: 16px; padding: 16px 20px; margin-bottom: 24px;">
                    <p style="color: #DC2626; font-size: 14px; margin: 0; font-weight: 500;">Please fix the following errors:</p>
                    <ul style="margin-top: 8px; margin-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li style="color: #DC2626; font-size: 13px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Card -->
            <div style="background: white; border-radius: 24px; padding: 32px; margin-bottom: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
                
                <form method="POST" action="{{ route('admin.testimonials.update', $testimonial->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 32px;">
                        
                        <!-- Left Column -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            
                            <!-- Name Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Client Name <span style="color: #EF4444;">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="e.g., John Doe">
                                @error('name')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Role/Position Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Client Role / Position
                                </label>
                                <input type="text" name="role" value="{{ old('role', $testimonial->role) }}"
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="e.g., CEO at TechStart, Agency Owner">
                                <p style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Example: CEO, Founder, Marketing Director</p>
                                @error('role')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Visibility Status Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Visibility Status
                                </label>
                                <div style="display: flex; gap: 24px; align-items: center; padding: 8px 0;">
                                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                        <input type="radio" name="is_visible" value="1" {{ old('is_visible', $testimonial->is_visible) == '1' ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #F97316;">
                                        <span style="font-size: 14px; color: #374151;">Show on Website</span>
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                        <input type="radio" name="is_visible" value="0" {{ old('is_visible', $testimonial->is_visible) == '0' ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #F97316;">
                                        <span style="font-size: 14px; color: #374151;">Hide (Draft)</span>
                                    </label>
                                </div>
                                <p style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Only visible testimonials will appear on your public portfolio.</p>
                                @error('is_visible')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            
                            <!-- Message Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Testimonial Message <span style="color: #EF4444;">*</span>
                                </label>
                                <textarea name="message" required rows="8"
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit; resize: vertical;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="Write the testimonial message here...">{{ old('message', $testimonial->message) }}</textarea>
                                <p style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Use quotes to make it more authentic (e.g., "Great work!")</p>
                                @error('message')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Preview Section -->
                            <div style="background: #F9FAFB; border-radius: 16px; padding: 20px; border: 1px solid #F3F4F6;">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span style="font-size: 13px; font-weight: 500; color: #374151;">Live Preview</span>
                                </div>
                                <div id="previewCard" style="background: white; border-radius: 12px; padding: 16px; border: 1px solid #E5E7EB;">
                                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                                        <div id="previewAvatar" style="width: 45px; height: 45px; background: #F97316; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 14px;">{{ substr($testimonial->name, 0, 2) }}</div>
                                        <div>
                                            <div style="font-weight: 600; color: #1a1a1a;" id="previewName">{{ $testimonial->name }}</div>
                                            <div style="font-size: 11px; color: #8b8b8b;" id="previewRole">{{ $testimonial->role ?? 'Role' }}</div>
                                        </div>
                                    </div>
                                    <p style="font-size: 13px; color: #5e5e5e; line-height: 1.5; margin: 0;" id="previewMessage">{{ $testimonial->message }}</p>
                                    <div style="margin-top: 10px; color: #FBBF24;" id="previewStars">★★★★★</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div style="display: flex; gap: 16px; justify-content: flex-end; margin-top: 32px; padding-top: 24px; border-top: 1px solid #F3F4F6;">
                        <a href="{{ route('admin.testimonials.index') }}" style="padding: 12px 28px; background: white; color: #374151; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid #E5E7EB; transition: all 0.2s;" onmouseover="this.style.background='#F9FAFB';" onmouseout="this.style.background='white';">Cancel</a>
                        <button type="submit" style="padding: 12px 32px; background: #F97316; color: white; border-radius: 40px; font-size: 14px; font-weight: 500; border: none; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#EA580C'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#F97316'; this.style.transform='translateY(0)';">Update Testimonial</button>
                    </div>
                    
                </form>
            </div>
        </div>
        
        <!-- Live Preview Script -->
        <script>
            // Live preview functionality
            const nameInput = document.querySelector('input[name="name"]');
            const roleInput = document.querySelector('input[name="role"]');
            const messageInput = document.querySelector('textarea[name="message"]');
            
            const previewName = document.getElementById('previewName');
            const previewRole = document.getElementById('previewRole');
            const previewMessage = document.getElementById('previewMessage');
            const previewAvatar = document.getElementById('previewAvatar');
            
            function updatePreview() {
                // Update name
                const name = nameInput?.value || 'Client Name';
                previewName.textContent = name;
                
                // Update initials
                if (previewAvatar && name !== 'Client Name' && name.length > 0) {
                    const initials = name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
                    previewAvatar.textContent = initials;
                } else if (previewAvatar) {
                    previewAvatar.textContent = 'JD';
                }
                
                // Update role
                previewRole.textContent = roleInput?.value || 'Role';
                
                // Update message
                previewMessage.textContent = messageInput?.value || 'Testimonial message will appear here...';
            }
            
            if (nameInput) nameInput.addEventListener('input', updatePreview);
            if (roleInput) roleInput.addEventListener('input', updatePreview);
            if (messageInput) messageInput.addEventListener('input', updatePreview);
        </script>
        
        <!-- Responsive Styles -->
        <style>
            @media (max-width: 768px) {
                div[style*="grid-template-columns: repeat(2, 1fr)"] {
                    grid-template-columns: 1fr !important;
                    gap: 20px !important;
                }
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 20px 20px 32px 20px !important;
                }
                div[style*="display: flex; gap: 16px; justify-content: flex-end"] {
                    flex-direction: column;
                }
                div[style*="display: flex; gap: 16px; justify-content: flex-end"] a,
                div[style*="display: flex; gap: 16px; justify-content: flex-end"] button {
                    width: 100%;
                    text-align: center;
                }
                div[style*="display: flex; gap: 24px; align-items: center"] {
                    flex-direction: column;
                    align-items: flex-start !important;
                    gap: 12px !important;
                }
            }
            @media (max-width: 480px) {
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 16px 16px 24px 16px !important;
                }
            }
        </style>
        
    </div>
</x-app-layout>