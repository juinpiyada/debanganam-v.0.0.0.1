<?php
$pageTitle = "Frequently Asked Questions | Debanganam Old Age Home, Sonarpur, Kolkata";
$pageDescription = "Find answers to common questions about Debanganam Old Age Home in Sonarpur, Kolkata: care units, bedridden & post-operative care, medical equipment, pricing, and admissions.";
include 'header.php';
?>

  <main class="pt-24 md:pt-28 pb-16 bg-[#F9FBF9]">
    <!-- Page Header -->
    <section class="py-12 md:py-16 bg-gradient-to-br from-[#A8D5BA]/25 via-white to-[#A8D5BA]/10 border-b border-gray-100">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 bg-[#A8D5BA]/25 text-[#2E5C42] font-semibold text-sm rounded-full mb-4">FAQ</span>
        <h1 class="text-3xl md:text-5xl font-bold text-[#333333] mb-4">Frequently Asked Questions</h1>
        <p class="text-gray-600 text-base md:text-lg max-w-2xl mx-auto">
          Clear answers about our care units, medical support, admission process, and 24/7 assistance at Debanganam Old Age Home.
        </p>
      </div>
    </section>

    <!-- FAQ Accordion -->
    <section class="py-12 md:py-16">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
          <?php
          $faqs = [
            [
              "q" => "What care units and services do you offer at Debanganam Old Age Home?",
              "a" => "We offer Assisted Living / Elderly Care, a Care Unit, and a Special Care Unit for bedridden or post-operative seniors. Depending on the unit, support includes 24/7 sharing aya and nursing care, meals, lodging, laundry, doctor consultations, saline, Ryles tube care, bedsore dressing, and medical equipment support."
            ],
            [
              "q" => "Do you accept bedridden, post-operative, or specially abled seniors?",
              "a" => "Yes. Our team specializes in dedicated care for bedridden elders, post-operative recovery, and mentally or physically challenged individuals, with over 14 years of experience and 105+ families served."
            ],
            [
              "q" => "What medical equipment and diagnostics are available on-site?",
              "a" => "We support essential care with oxygen, nebulizers, oximeters, BP monitors, air mattresses and medical beds (in the Special Care Unit), and at-bed blood test facilities."
            ],
            [
              "q" => "How quickly can a resident reach a hospital in an emergency?",
              "a" => "We provide ambulance support and coordinate access to nearby hospitals within 15 minutes when escalation is required."
            ],
            [
              "q" => "What is included in Assisted Living and the female dormitory?",
              "a" => "Our Assisted Living and female dormitory setup includes food, lodging, laundry, bed, cabinet, TV, and common attendance. Medical expenses are billed separately."
            ],
            [
              "q" => "How are medical expenses and pricing handled?",
              "a" => "Because every senior's health needs differ, exact pricing is shared after assessment. Core lodging and basic care are separated from extra medical expenses such as specialized treatments, diagnostics, or consumables."
            ],
            [
              "q" => "Which areas do you serve around Kolkata and South 24 Parganas?",
              "a" => "We serve families from Sonarpur, Garia, Narendrapur, Kamalgazi, Jadavpur, Dhakuria, Tollygunge, Baghajatin, Baruipur, South 24 Parganas, Ultadanga, and Sealdah/Raja Bazar and from anywhere."
            ],
            [
              "q" => "How can families enquire about admission or urgent placement?",
              "a" => 'You can call us directly at <a href="tel:+917605869720" class="text-[#E53935] font-semibold hover:underline">076058 69720</a> or message us on WhatsApp (<a href="https://wa.me/7605869720" target="_blank" rel="noopener noreferrer" class="text-[#2E5C42] font-semibold hover:underline">https://wa.me/7605869720</a>) anytime, as our team operates 24 hours a day.'
            ],
            [
              "q" => "What should we prepare before scheduling a visit or admission?",
              "a" => "Bring recent prescriptions, discharge summaries, diagnostic reports, and a list of current medications or dietary restrictions so our care team can recommend the right unit."
            ],
            [
              "q" => "Can care transition between units if my parent's health changes?",
              "a" => "Yes. Residents can be evaluated for movement between Assisted Living, the Care Unit, and the Special Care Unit as their mobility or medical needs evolve."
            ],
            [
              "q" => "Do you provide personalized updates for relatives living far away or abroad?",
              "a" => "Yes—contact our care desk via phone or WhatsApp to coordinate check-ins, care updates, and visit arrangements with the duty team."
            ]
          ];
          foreach ($faqs as $idx => $item):
          ?>
          <details class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow" <?php echo $idx === 0 ? 'open' : ''; ?>>
            <summary class="flex items-center justify-between cursor-pointer p-5 md:p-6 font-semibold text-[#333333] text-base md:text-lg list-none">
              <span><?php echo $item['q']; ?></span>
              <span class="ml-4 flex-shrink-0 w-8 h-8 rounded-full bg-[#A8D5BA]/20 text-[#2E5C42] flex items-center justify-center transition-transform duration-200 group-open:rotate-180">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
              </span>
            </summary>
            <div class="px-5 md:px-6 pb-5 md:pb-6 text-gray-600 leading-relaxed border-t border-gray-50 pt-4">
              <?php echo $item['a']; ?>
            </div>
          </details>
          <?php endforeach; ?>
        </div>

        <!-- CTA Box -->
        <div class="mt-12 bg-white rounded-3xl p-8 border border-gray-100 shadow-md text-center">
          <h2 class="text-2xl font-bold text-[#333333] mb-2">Still Have Questions?</h2>
          <p class="text-gray-600 mb-6">Our care desk is available 24/7 to help you choose the right unit for your loved one.</p>
          <div class="flex flex-wrap justify-center gap-4">
            <a href="tel:+917605869720" class="px-6 py-3 bg-[#E53935] text-white font-semibold rounded-xl hover:bg-red-700 transition-colors shadow-sm">
              Call 076058 69720
            </a>
            <a href="https://wa.me/7605869720" target="_blank" rel="noopener noreferrer" class="px-6 py-3 bg-[#A8D5BA] text-[#333333] font-semibold rounded-xl hover:bg-[#95c7a8] transition-colors shadow-sm">
              WhatsApp Us
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include 'footer.php'; ?>
