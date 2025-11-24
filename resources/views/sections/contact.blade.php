{{-- resources/views/sections/contact.blade.php --}}
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold">Book a Free VAT Consultation</h2>
                <p class="text-muted">
                    Fill in the form and our VAT experts will contact you within 24 hours.
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <form action="#" method="post">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <input type="text" name="company" class="form-control" placeholder="Company Name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="you@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="4" class="form-control" placeholder="Tell us a bit about your VAT challenges"></textarea>
                    </div>
                    <button class="btn btn-success w-100">
                        Submit Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
