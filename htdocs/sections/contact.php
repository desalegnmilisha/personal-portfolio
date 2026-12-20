
<section class="contact" id="contact">

    <h2>Contact Me</h2>

    <p>Let's work together. Send me a message!</p>

    <?php if (isset($_GET['status'])): ?>

        <?php if ($_GET['status'] === 'success'): ?>

            <p class="success-message">
                Your message was sent successfully!
            </p>

        <?php elseif ($_GET['status'] === 'error'): ?>

            <p class="error-message">
                Please fill in all fields correctly.
            </p>

        <?php endif; ?>

    <?php endif; ?>

    <form action="backend/contact_process.php"
          method="POST"
          class="contact-form">

        <input type="text"
               name="full_name"
               placeholder="Your Full Name"
               maxlength="100"
               required>

        <input type="email"
               name="email"
               placeholder="Your Email Address"
               maxlength="150"
               required>

        <input type="text"
               name="subject"
               placeholder="Message Subject"
               maxlength="200"
               required>

        <textarea name="message"
                  placeholder="Your Message"
                  rows="6"
                  required></textarea>

        <button type="submit" class="btn">
            Send Message
        </button>

    </form>

</section>
