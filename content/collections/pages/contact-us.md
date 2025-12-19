---
id: 3f444100-9505-41dc-a412-fb14318d9598
blueprint: contact_page
title: 'Contact Us'
updated_by: ca4f7b20-c008-4513-ac0e-0dc37f5922d3
updated_at: 1741668499
---
<div class="grid md:grid-cols-2 gap-8">
  <!-- Contact Info -->
  <div class="space-y-6">
    <div class="flex items-center space-x-5">
      <svg xmlns="http://www.w3.org/2000/svg" class="text-custom-purple text-2xl" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 12.79V4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v1.34a3.44 3.44 0 0 0-1-.14 3 3 0 1 0 3 3 2.44 2.44 0 0 0-.18-1.48V8a2 2 0 0 0-2 2h-2a2 2 0 0 0-2-2v-.45a4 4 0 1 0 0 7.91V16a2 2 0 0 0-2 2h-1a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2v-5a2 2 0 0 0-2-2h-1a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v-.3a2.99 2.99 0 1 0 2.18-4.82A2.99 2.99 0 0 0 21 12.79z"></path>
      </svg>
      <span class="text-lg text-gray-700">650-414-0214</span>
    </div>
    <div class="flex items-center space-x-5">
      <svg xmlns="http://www.w3.org/2000/svg" class="text-custom-purple text-2xl" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 12l-4 4-1.5-1.5 2-2h-7v-2h7l-2-2 1.5-1.5 4 4z"></path>
      </svg>
      <span class="text-lg text-gray-700">seo@seoglide.com</span>
    </div>
    <div class="flex items-start space-x-5">
      <svg xmlns="http://www.w3.org/2000/svg" class="text-custom-purple text-2xl" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2zm0 18c4.41 0 8-3.59 8-8s-3.59-8-8-8-8 3.59-8 8 3.59 8 8 8z"></path>
      </svg>
      <span class="text-lg text-gray-700">
        San Jose, CA 95113
      </span>
    </div>

    <!-- Google Map -->
    <iframe
      class="w-full rounded-lg shadow-lg"
      height="300"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12689.570052584631!2d-121.90296920752502!3d37.33321511518656!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fcca49070ecd5%3A0x419e627bef1b908f!2sSan%20Jose%2C%20CA%2095113%2C%20USA!5e0!3m2!1sen!2sin!4v1741158165931!5m2!1sen!2sin"
      allowfullscreen=""
      loading="lazy"
    ></iframe>
  </div>

  <!-- Contact Form -->
  <form class="space-y-6">
    <div class="relative">
      <input
        type="text"
        name="name"
        placeholder="Your Name"
        required
        class="w-full px-6 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-custom-purple text-gray-700"
      />
    </div>
    <div class="relative">
      <input
        type="email"
        name="email"
        placeholder="Your Email"
        required
        class="w-full px-6 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-custom-purple text-gray-700"
      />
    </div>
    <div class="relative">
      <textarea
        name="message"
        placeholder="Your Message"
        rows="5"
        required
        class="w-full px-6 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-custom-purple text-gray-700"
      ></textarea>
    </div>
    <button
      type="submit"
      class="w-full py-3 mt-6 bg-custom-purple rounded-xl font-bold text-white hover:border hover:border-custom-purple hover:text-custom-purple hover:bg-white transition-all"
    >
      Send Message
    </button>
  </form>
</div>