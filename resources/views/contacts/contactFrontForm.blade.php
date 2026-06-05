   @section('styles')
       <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

       <style>
           .contact-card {
               background: #fff;
               padding: 30px;
               border-radius: 20px;
               box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
           }

           .contact-card .form-label {
               font-weight: 600;
               color: #344054;
               margin-bottom: 8px;
           }

           .contact-card .form-control,
           .contact-card .select2-container--default .select2-selection--single {
               border: 1px solid #d0d5dd;
               border-radius: 12px;
               min-height: 50px;
               padding: 10px 15px;
               transition: all .3s ease;
           }

           .contact-card textarea.form-control {
               min-height: 140px;
           }

           .contact-card .form-control:focus {
               border-color: #0d6efd;
               box-shadow: 0 0 0 4px rgba(13, 110, 253, .15);
           }

           .contact-card .btn-save {
               background: #0d6efd;
               border: none;
               padding: 12px 35px;
               border-radius: 12px;
               font-weight: 600;
               color: #fff;
               transition: .3s;
           }

           .contact-card .btn-save:hover {
               transform: translateY(-2px);
               box-shadow: 0 8px 20px rgba(13, 110, 253, .3);
           }

           .contact-card .error {
               font-size: 14px;
               margin-top: 5px;
           }

           .ck-editor__editable {
               min-height: 220px !important;
           }
       </style>
   @endsection
   <div class="row">
       <div class="col-lg-10 mx-auto">
           <div class="contact-card">

               <form class="row g-4"
                   action="{{ isset($contact) ? route('admin.contact.update', ['contact' => $contact->id]) : route('admin.contact.store') }}"
                   method="POST">

                   @csrf

                   @if (isset($contact))
                       @method('PUT')
                   @endif
                   <div class="mb-3 col-6">
                       <label for="name" class="form-label">Name</label>
                       <input type="text" placeholder="Name ..." name="name"
                           value="{{ old('name', isset($contact) ? $contact->name : '') }}" class="form-control"
                           id="name" aria-describedby="nameHelp" required />

                       @error('name')
                           <div class="error text-danger">
                               {{ $message }}
                           </div>
                       @enderror
                   </div>
                   <div class="mb-3 col-6">
                       <label for="email" class="form-label">Email</label>
                       <input type="text" placeholder="Email ..." name="email"
                           value="{{ old('email', isset($contact) ? $contact->email : '') }}" class="form-control"
                           id="email" aria-describedby="emailHelp" required />

                       @error('email')
                           <div class="error text-danger">
                               {{ $message }}
                           </div>
                       @enderror
                   </div>
                   <div class="mb-3 col-6">
                       <label for="subject" class="form-label">Subject</label>
                       <input type="text" placeholder="Subject ..." name="subject"
                           value="{{ old('subject', isset($contact) ? $contact->subject : '') }}" class="form-control"
                           id="subject" aria-describedby="subjectHelp" required />

                       @error('subject')
                           <div class="error text-danger">
                               {{ $message }}
                           </div>
                       @enderror
                   </div>
                   <div class="mb-3 col-6">
                       <label for="phone" class="form-label">Phone</label>
                       <input type="text" placeholder="Phone ..." name="phone"
                           value="{{ old('phone', isset($contact) ? $contact->phone : '') }}" class="form-control"
                           id="phone" aria-describedby="phoneHelp" required />

                       @error('phone')
                           <div class="error text-danger">
                               {{ $message }}
                           </div>
                       @enderror
                   </div>
                   <div class="mb-3 col-6">
                       <label for="content" class="form-label">Content</label>
                       <textarea name="content" class="form-control" id="content" aria-describedby="contentHelp">{{ old('content', isset($contact) ? $contact->content : '') }}</textarea>

                       @error('content')
                           <div class="error text-danger">
                               {{ $message }}
                           </div>
                       @enderror
                   </div>

                   <div class="col-12 text-end">
                       <button type="submit" class="btn-save">
                           <i class="fas fa-save me-2"></i>
                           {{ isset($contact) ? 'Update Contact' : 'Create Contact' }}
                       </button>
                   </div>
               </form>
           </div>
       </div>
   </div>

   @section('scripts')
       <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
           crossorigin="anonymous"></script>
       <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
       <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>

       <script>
           const textareas = document.querySelectorAll('textarea');
           textareas.forEach((textarea) => {
               ClassicEditor
                   .create(textarea)
                   .catch(error => {
                       console.error(error);
                   });
           });

           $(document).ready(function() {
               $('select').select2();
           });

           function triggerFileInput(fieldId) {
               const fileInput = document.getElementById(fieldId);
               if (fileInput) {
                   fileInput.click();
               }
           }

           const imageUploads = document.querySelectorAll('.imageUpload');
           imageUploads.forEach(function(imageUpload) {
               imageUpload.addEventListener('change', function(event) {
                   event.preventDefault()
                   const files = this.files; // Récupérer tous les fichiers sélectionnés
                   console.log(files)
                   if (files && files.length > 0) {
                       const previewContainer = document.getElementById('preview_' + this.id);
                       previewContainer.innerHTML = ''; // Effacer le contenu précédent

                       for (let i = 0; i < files.length; i++) {
                           const file = files[i];
                           if (file) {
                               const reader = new FileReader();
                               const img = document.createElement(
                                   'img'); // Créer un élément img pour chaque image

                               reader.onload = function(event) {
                                   img.src = event.target.result;
                                   img.alt = "Prévisualisation de l'image"
                                   img.style.maxWidth = '100px';
                                   img.style.display = 'block';
                               }

                               reader.readAsDataURL(file);
                               previewContainer.appendChild(img); // Ajouter l'image à la prévisualisation
                               console.log({
                                   img
                               })
                               console.log({
                                   previewContainer
                               })
                           }
                       }
                       console.log({
                           previewContainer
                       })
                   }
               });
           });
       </script>
   @endsection
