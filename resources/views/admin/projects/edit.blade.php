<x-app-layout>
    <!-- Projects Edit Page - Full Width -->
    <div style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; width: 100%; margin: 0; padding: 0;">

        <div style="padding: 28px 32px 48px 32px; max-width: 100%;">

            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 32px;">
                <div>
                    <h1 style="font-size: clamp(24px, 5vw, 28px); font-weight: 600; color: #111827; margin: 0 0 6px 0;">Edit Project</h1>
                    <p style="font-size: 14px; color: #6B7280; margin: 0;">Update your portfolio project information.</p>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.projects.index') }}" style="display: flex; align-items: center; gap: 8px; background: white; color: #374151; padding: 10px 20px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 1px solid #E5E7EB;" onmouseover="this.style.background='#F9FAFB'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Projects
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
                
                <form method="POST" action="{{ route('admin.projects.update', $project->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;">
                        
                        <!-- Left Column -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            
                            <!-- Title Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Project Title <span style="color: #EF4444;">*</span>
                                </label>
                                <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="e.g., Client CRM System">
                                @error('title')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Description Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Description <span style="color: #EF4444;">*</span>
                                </label>
                                <textarea name="description" required rows="5"
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit; resize: vertical;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="Describe what the project does, the problem it solves, and key features...">{{ old('description', $project->description) }}</textarea>
                                @error('description')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Image Upload Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Project Image
                                </label>
                                
                                <!-- Current Image Preview -->
                                @if($project->image)
                                    <div style="margin-bottom: 16px;">
                                        <p style="font-size: 12px; color: #6B7280; margin-bottom: 8px;">Current Image:</p>
                                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" style="max-width: 200px; max-height: 150px; border-radius: 12px; border: 1px solid #E5E7EB;">
                                    </div>
                                @endif
                                
                                <div style="border: 2px dashed {{ $errors->has('image') ? '#EF4444' : '#E5E7EB' }}; border-radius: 16px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;" 
                                    onmouseover="this.style.borderColor='#F97316'; this.style.background='#FFF7ED';"
                                    onmouseout="this.style.borderColor='{{ $errors->has('image') ? '#EF4444' : '#E5E7EB' }}'; this.style.background='transparent';"
                                    onclick="document.getElementById('imageInput').click();">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5" style="margin: 0 auto 12px;">
                                        <rect x="2" y="4" width="20" height="16" rx="2" ry="2"/>
                                        <circle cx="8.5" cy="10.5" r="2.5"/>
                                        <path d="M21 15l-5-4-3 3-4-4-5 5"/>
                                    </svg>
                                    <p style="font-size: 14px; color: #6B7280; margin-bottom: 8px;">Click to upload new image or drag and drop</p>
                                    <p style="font-size: 12px; color: #9CA3AF;">PNG, JPG, JPEG, WEBP up to 5MB (Leave empty to keep current)</p>
                                    <input type="file" name="image" id="imageInput" accept="image/*" style="display: none;" onchange="previewImage(this);">
                                </div>
                                <div id="imagePreview" style="margin-top: 16px; display: none;">
                                    <img id="previewImg" src="#" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 12px; border: 1px solid #E5E7EB;">
                                    <button type="button" onclick="removeImage()" style="margin-top: 8px; padding: 4px 12px; background: #FEE2E2; color: #DC2626; border: none; border-radius: 20px; font-size: 12px; cursor: pointer;">Remove New Image</button>
                                </div>
                                @error('image')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            
                            <!-- Tech Stack Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Tech Stack
                                </label>
                                <textarea name="tech_stack" rows="3"
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit; resize: vertical;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="e.g., Laravel, React, MySQL, Tailwind CSS (Comma separated)">{{ old('tech_stack', $project->tech_stack) }}</textarea>
                                <p style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Enter technologies used (comma separated)</p>
                                @error('tech_stack')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Outcome Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Outcome / Results
                                </label>
                                <textarea name="outcome" rows="3"
                                    style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit; resize: vertical;"
                                    onfocus="this.style.borderColor='#F97316'; this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)';"
                                    onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';"
                                    placeholder="e.g., Client manages 50+ active leads efficiently, 40% increase in conversion">{{ old('outcome', $project->outcome) }}</textarea>
                                <p style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Highlight measurable results or achievements</p>
                                @error('outcome')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Status Field -->
                            <div>
                                <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Status
                                </label>
                                <select name="status" style="width: 100%; padding: 12px 16px; border: 1px solid #E5E7EB; border-radius: 12px; font-size: 14px; background: white; cursor: pointer; outline: none; font-family: inherit;"
                                    onfocus="this.style.borderColor='#F97316';" onblur="this.style.borderColor='#E5E7EB';">
                                    <option value="Published" {{ old('status', $project->status) == 'Published' ? 'selected' : '' }}>Published</option>
                                    <option value="In Progress" {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Draft" {{ old('status', $project->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                    <p style="color: #EF4444; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div style="display: flex; gap: 16px; justify-content: flex-end; margin-top: 32px; padding-top: 24px; border-top: 1px solid #F3F4F6;">
                        <a href="{{ route('admin.projects.index') }}" style="padding: 12px 28px; background: white; color: #374151; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid #E5E7EB; transition: all 0.2s;" onmouseover="this.style.background='#F9FAFB';" onmouseout="this.style.background='white';">Cancel</a>
                        <button type="submit" style="padding: 12px 32px; background: #F97316; color: white; border-radius: 40px; font-size: 14px; font-weight: 500; border: none; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#EA580C'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#F97316'; this.style.transform='translateY(0)';">Update Project</button>
                    </div>
                    
                </form>
            </div>
        </div>
        
        <!-- Image Preview & Remove Script -->
        <script>
            let selectedFile = null;
            
            function previewImage(input) {
                const preview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                
                if (input.files && input.files[0]) {
                    selectedFile = input.files[0];
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                } else {
                    preview.style.display = 'none';
                    selectedFile = null;
                }
            }
            
            function removeImage() {
                const fileInput = document.getElementById('imageInput');
                const preview = document.getElementById('imagePreview');
                fileInput.value = '';
                preview.style.display = 'none';
                selectedFile = null;
            }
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
            }
            @media (max-width: 480px) {
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 16px 16px 24px 16px !important;
                }
            }
        </style>
        
    </div>
</x-app-layout>