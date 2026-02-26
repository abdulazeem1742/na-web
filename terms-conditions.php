<?php 
$page_title = "Terms & Conditions | NeuraSafe";
include 'includes/header.php'; ?>

<style>
      :root {
         --main-gradient: linear-gradient(141deg, #070f29 22.26%, #9341a5 94.23%);
      }

      .pricing-card {
         background: var(--main-gradient);
         border: 1px solid rgba(255, 255, 255, 0.1);
         border-radius: 25px;
         color: white;
         height: 650px; /* Fixed height to keep cards uniform */
         display: flex;
         flex-direction: column;
         overflow: hidden;
         transition: transform 0.3s ease;
      }

      .pricing-card:hover {
         transform: translateY(-5px);
      }

      .card-header {
         background: transparent;
         border-bottom: 1px solid rgba(255,255,255,0.1);
         padding: 45px 20px 25px;
         flex-shrink: 0;
      }

      .price-tag {
         font-size: 2rem;
         font-weight: 700;
         margin: 5px 0;
      }

      /* Scrollable Content Area */
      .card-scroll-content {
         flex-grow: 1;
         overflow-y: auto;
         padding: 10px 25px;
         margin-bottom: 10px;
         /* Custom Scrollbar for Chrome/Safari */
      }
      
      .card-scroll-content::-webkit-scrollbar {
         width: 4px;
      }
      .card-scroll-content::-webkit-scrollbar-track {
         background: rgba(255, 255, 255, 0.05);
      }
      .card-scroll-content::-webkit-scrollbar-thumb {
         background: rgba(255, 255, 255, 0.2);
         border-radius: 10px;
      }

      .section-title {
         font-size: 0.8rem;
         text-transform: uppercase;
         letter-spacing: 1px;
         font-weight: 700;
         color: #fff;
         margin-bottom: 15px;
         margin-top: 20px;
         opacity: 0.9;
      }

      .feature-list {
         list-style: none;
         padding: 0;
         font-size: 0.9rem;
      }

      .feature-list li {
         margin-bottom: 10px;
         display: flex;
         align-items: flex-start;
         color: rgba(255, 255, 255, 0.85);
      }

      .feature-list i {
         margin-right: 12px;
         margin-top: 4px;
         font-size: 0.85rem;
         color: #fff; /* All icons white */
      }

        /* Footer with Button */
      .card-footer-action {
         padding: 20px 25px 30px;
         text-align: center;
         flex-shrink: 0;
         border-top: 1px solid rgba(255,255,255,0.1);
      }
      .popular-badge {
         position: absolute;
         top: 10px;
         right: 10px;
         background: #d156db ;
         padding: 4px 12px;
         border-radius: 10px;
         font-size: 0.65rem;
         font-weight: 700;
         text-transform: uppercase;
      }
      .pricing-plan-section1 {
         position: relative;
      }
      .pricing-top-section {
         background: radial-gradient(44.79% 54.43% at 50% 45.57%, #4c0252 0%, #070f29 85%);
         padding: 300px 0 200px;
      }
      .pricing-middle-section {
         padding: 80px 0 80px;
      }
      .pricing-top-section h1 {
         color: #fff;
         font-size: 70px;
      }
      .card-header h3 {
         color: #fff;
         font-size: 25px;
      }
      .content-card ul li {
         color : #070f29 !important;
      }
      .content-card ul {
      padding-left : 20px;
      }
      h2 {
      font-size: 35px !important;
      font-weight: 600 !important;
      color : #070f29;
      line-height: 2;
      }
      h3 {
      font-size: 25px !important;
      font-weight: 600 !important;
      line-height: 1.5;
      }
      p {
      font-size: 16px;
      color : #070f29;
      }

     
      @media (max-width: 767px) {
         .pricing-top-section {
            padding: 200px 0 150px;
         }
         .pricing-top-section h1 {
            font-size: 40px;
         }
         h2 {
            font-size: 28px !important;
         }
         h3 {
            font-size: 20px !important;
         }
      }
      @media (max-width: 575px) {
         .pricing-top-section h1 {
            font-size: 28px;
         }
         h2 {
            font-size: 20px !important;
         }
         h3 {
            font-size: 18px !important;
         }
      }
    </style>

<div class="pricing-plan-section1">
   <div class="pricing-top-section">
      <div class="container-1550">
         <div class="text-center mb-5">
            <h1 class="fw-bold">Terms & Conditions</h1>
         </div>
      </div>
   </div>
   <div class="pricing-middle-section pb-80">
      <div class="container-1550">
         <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-card">
                    
                    <h2>1. ACCEPTANCE OF TERMS</h2>
                    <p>By accessing and using NeuraSafe ("the Service", "the Platform", "we", "us", or "our"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>

                    <h2>2. DESCRIPTION OF SERVICE</h2>
                    <p>NeuraSafe is a safety management and compliance platform designed to assist organizations in creating, managing, and maintaining safety documentation, risk assessments, incident reports, and related compliance materials. The Service provides AI-powered document generation, templates, and workflow management tools.</p>

                    <h2>3. USER ACCOUNT AND REGISTRATION</h2>
                    <h3>3.1 Account Creation</h3>
                    <ul>
                        <li>You must provide accurate, current, and complete information during registration</li>
                        <li>You are responsible for maintaining the confidentiality of your account credentials</li>
                        <li>You are responsible for all activities that occur under your account</li>
                        <li>You must notify us immediately of any unauthorized use of your account</li>
                    </ul>
                    <h3>3.2 Account Eligibility</h3>
                    <ul>
                        <li>You must be at least 18 years old to use the Service</li>
                        <li>You must have the legal authority to bind your organization to these Terms</li>
                        <li>You must comply with all applicable laws and regulations</li>
                    </ul>

                    <h2>4. USER RESPONSIBILITIES AND CONDUCT</h2>
                    <h3>4.1 Acceptable Use</h3>
                    <p>You agree to use the Service only for lawful purposes and in accordance with these Terms. You agree not to:</p>
                    <ul>
                        <li>Violate any applicable local, state, national, or international law or regulation</li>
                        <li>Transmit any material that is abusive, harassing, defamatory, libelous, invasive of another's privacy, hateful, or racially, ethnically, or otherwise objectionable</li>
                        <li>Impersonate any person or entity or falsely state or otherwise misrepresent your affiliation with a person or entity</li>
                        <li>Interfere with or disrupt the Service or servers or networks connected to the Service</li>
                        <li>Attempt to gain unauthorized access to any portion of the Service, other accounts, computer systems, or networks connected to the Service</li>
                        <li>Use the Service in any manner that could damage, disable, overburden, or impair our servers or networks</li>
                    </ul>
                    <h3>4.2 Prohibited Content</h3>
                    <p>You agree not to use the Service to create, upload, transmit, or store any content that:</p>
                    <ul>
                        <li>Contains malicious code, viruses, worms, or other harmful software</li>
                        <li>Infringes upon the intellectual property rights of others</li>
                        <li>Contains false, misleading, or fraudulent information</li>
                        <li>Violates any applicable laws or regulations</li>
                    </ul>

                    <h2>5. USER-GENERATED CONTENT AND LIABILITY</h2>
                    <h3>5.1 User Responsibility for Content</h3>
                    <p>You are solely responsible for all content, data, information, and materials that you input, upload, transmit, or otherwise make available through the Service ("User Content"). You represent and warrant that:</p>
                    <ul>
                        <li>You own or have the necessary rights, licenses, and permissions to use and authorize us to use all User Content</li>
                        <li>Your User Content does not violate any third-party rights, including intellectual property, privacy, or publicity rights</li>
                        <li>Your User Content complies with all applicable laws and regulations</li>
                    </ul>

                    <div class="important-box">
                        <strong>5.2 Disclaimer of Liability for Harmful Content</strong><br>
                        <p><strong>IMPORTANT:</strong> We are not responsible for any User Content that may be harmful, dangerous, illegal, or inappropriate.</p>
                        <p>Specifically, and without limitation, if a user inputs, uploads, or generates content that includes information about how to make explosives, bombs, weapons, or any other dangerous or illegal materials or activities, NeuraSafe and its operators, employees, affiliates, and partners will not be held responsible or liable for:</p>
                        <ul>
                            <li>The creation, distribution, or use of such content</li>
                            <li>Any harm, damage, injury, or loss resulting from such content</li>
                            <li>Any legal consequences arising from such content</li>
                            <li>Any misuse of the Service to generate or disseminate harmful information</li>
                        </ul>
                        <p>Users are solely and entirely responsible for ensuring that all content they create, input, or generate through the Service complies with applicable laws and does not promote, facilitate, or enable illegal or harmful activities. Any use of the Service to create content related to explosives, weapons, or other dangerous materials is strictly prohibited and may result in immediate termination of your account and reporting to appropriate authorities.</p>
                    </div>

                    <h3>5.3 Content Monitoring</h3>
                    <p>While we reserve the right to monitor, review, and remove User Content that violates these Terms, we are under no obligation to do so. We do not pre-screen User Content and assume no responsibility or liability for User Content.</p>

                    <h3>5.4 Content Removal</h3>
                    <p>We reserve the right to remove, edit, or refuse to post any User Content for any reason, including but not limited to content that we determine, in our sole discretion, violates these Terms or is otherwise objectionable.</p>

                    <h2>6. INTELLECTUAL PROPERTY RIGHTS</h2>
                    <h3>6.1 Service Ownership</h3>
                    <p>The Service, including all content, features, functionality, and technology, is owned by NeuraSafe and is protected by international copyright, trademark, patent, trade secret, and other intellectual property laws.</p>
                    <h3>6.2 User Content License</h3>
                    <p>By submitting User Content to the Service, you grant us a worldwide, non-exclusive, royalty-free, perpetual, irrevocable, and fully sublicensable license to use, reproduce, modify, adapt, publish, translate, create derivative works from, distribute, and display such User Content in connection with the Service.</p>
                    <h3>6.3 Trademarks</h3>
                    <p>All trademarks, service marks, and trade names of NeuraSafe used on the Service are trademarks or registered trademarks of NeuraSafe.</p>

                    <h2>7. SUBSCRIPTION AND PAYMENT TERMS</h2>
                    <h3>7.1 Subscription Plans</h3>
                    <p>The Service may offer various subscription plans with different features and pricing. We reserve the right to modify subscription plans, features, and pricing at any time.</p>
                    <h3>7.2 Payment</h3>
                    <ul>
                        <li>Subscription fees are billed in advance on a recurring basis</li>
                        <li>All fees are non-refundable except as required by law</li>
                        <li>You are responsible for providing accurate payment information</li>
                        <li>We may suspend or terminate your account for non-payment</li>
                    </ul>
                    <h3>7.3 Free Trial</h3>
                    <p>We may offer free trials or free plans. Free plans may have limitations, including but not limited to watermarks on generated documents.</p>

                    <h2>8. PRIVACY AND DATA PROTECTION</h2>
                    <h3>8.1 Privacy Policy</h3>
                    <p>Your use of the Service is also governed by our Privacy Policy, which is incorporated into these Terms by reference. Please review our Privacy Policy to understand our practices regarding the collection and use of your information.</p>
                    <h3>8.2 Data Security</h3>
                    <p>We implement reasonable security measures to protect your data. However, no method of transmission over the Internet or electronic storage is 100% secure, and we cannot guarantee absolute security.</p>
                    <h3>8.3 Data Retention</h3>
                    <p>We will retain your data in accordance with our Privacy Policy and applicable laws. You may request deletion of your data by contacting us.</p>

                    <h2>9. DISCLAIMER OF WARRANTIES</h2>
                    <p>THE SERVICE IS PROVIDED "AS IS" AND "AS AVAILABLE" WITHOUT WARRANTIES OF ANY KIND, EITHER EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO IMPLIED WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, NON-INFRINGEMENT, OR COURSE OF PERFORMANCE.</p>
                    <p>WE DO NOT WARRANT THAT:</p>
                    <ul>
                        <li>The Service will be uninterrupted, secure, or error-free</li>
                        <li>The results obtained from using the Service will be accurate or reliable</li>
                        <li>Any errors in the Service will be corrected</li>
                        <li>The Service will meet your specific requirements</li>
                    </ul>

                    <h2>10. LIMITATION OF LIABILITY</h2>
                    <p>TO THE MAXIMUM EXTENT PERMITTED BY APPLICABLE LAW, IN NO EVENT SHALL NEURASAFE, ITS AFFILIATES, AGENTS, DIRECTORS, EMPLOYEES, SUPPLIERS, OR LICENSORS BE LIABLE FOR ANY INDIRECT, PUNITIVE, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR EXEMPLARY DAMAGES, INCLUDING WITHOUT LIMITATION DAMAGES FOR LOSS OF PROFITS, GOODWILL, USE, DATA, OR OTHER INTANGIBLE LOSSES, ARISING OUT OF OR RELATING TO THE USE OF, OR INABILITY TO USE, THE SERVICE.</p>
                    <p>TO THE MAXIMUM EXTENT PERMITTED BY APPLICABLE LAW, NEURASAFE ASSUMES NO LIABILITY OR RESPONSIBILITY FOR ANY:</p>
                    <ul>
                        <li>Errors, mistakes, or inaccuracies of content</li>
                        <li>Personal injury or property damage resulting from your access to or use of the Service</li>
                        <li>Any unauthorized access to or use of our servers and/or any personal information stored therein</li>
                        <li>Any interruption or cessation of transmission to or from the Service</li>
                        <li>Any bugs, viruses, trojan horses, or the like that may be transmitted to or through the Service</li>
                        <li>Any errors or omissions in any content or for any loss or damage incurred as a result of the use of any content posted, emailed, transmitted, or otherwise made available through the Service</li>
                    </ul>
                    <p>SPECIFICALLY, AND WITHOUT LIMITATION, NEURASAFE SHALL NOT BE LIABLE FOR ANY HARM, DAMAGE, INJURY, OR LOSS RESULTING FROM USER CONTENT THAT CONTAINS INFORMATION ABOUT EXPLOSIVES, WEAPONS, OR OTHER DANGEROUS OR ILLEGAL MATERIALS OR ACTIVITIES.</p>

                    <h2>11. INDEMNIFICATION</h2>
                    <p>You agree to defend, indemnify, and hold harmless NeuraSafe, its affiliates, licensors, and service providers, and its and their respective officers, directors, employees, contractors, agents, licensors, suppliers, successors, and assigns from and against any claims, liabilities, damages, judgments, awards, losses, costs, expenses, or fees (including reasonable attorneys' fees) arising out of or relating to:</p>
                    <ul>
                        <li>Your violation of these Terms</li>
                        <li>Your use of the Service</li>
                        <li>Your User Content</li>
                        <li>Your violation of any third-party rights</li>
                        <li>Your violation of any applicable laws or regulations</li>
                    </ul>
                    <p>This indemnification obligation specifically includes, without limitation, any claims, liabilities, damages, or losses arising from User Content that contains information about explosives, weapons, or other dangerous or illegal materials or activities.</p>

                    <h2>12. TERMINATION</h2>
                    <h3>12.1 Termination by You</h3>
                    <p>You may terminate your account at any time by contacting us or using the account deletion features in the Service.</p>
                    <h3>12.2 Termination by Us</h3>
                    <p>We may terminate or suspend your account and access to the Service immediately, without prior notice or liability, for any reason, including but not limited to:</p>
                    <ul>
                        <li>Your breach of these Terms</li>
                        <li>Your use of the Service for illegal or harmful purposes</li>
                        <li>Your creation or distribution of prohibited content, including but not limited to content related to explosives, weapons, or other dangerous materials</li>
                        <li>Non-payment of subscription fees</li>
                        <li>Extended periods of inactivity</li>
                    </ul>
                    <h3>12.3 Effect of Termination</h3>
                    <p>Upon termination, your right to use the Service will immediately cease. We may delete your account and User Content, subject to our data retention policies and applicable laws.</p>

                    <h2>13. MODIFICATIONS TO TERMS</h2>
                    <p>We reserve the right to modify these Terms at any time. We will notify you of any material changes by:</p>
                    <ul>
                        <li>Posting the new Terms on this page</li>
                        <li>Updating the "Last Updated" date</li>
                        <li>Sending you an email notification (if applicable)</li>
                        <li>Displaying a notice in the Service</li>
                    </ul>
                    <p>Your continued use of the Service after any modifications constitutes your acceptance of the modified Terms.</p>

                    <h2>14. GOVERNING LAW AND JURISDICTION</h2>
                    <p>These Terms shall be governed by and construed in accordance with the laws of [Jurisdiction], without regard to its conflict of law provisions. Any disputes arising out of or relating to these Terms or the Service shall be subject to the exclusive jurisdiction of the courts of [Jurisdiction].</p>

                    <h2>15. SEVERABILITY</h2>
                    <p>If any provision of these Terms is found to be unenforceable or invalid, that provision shall be limited or eliminated to the minimum extent necessary so that these Terms shall otherwise remain in full force and effect and enforceable.</p>

                    <h2>16. ENTIRE AGREEMENT</h2>
                    <p>These Terms, together with our Privacy Policy, constitute the entire agreement between you and NeuraSafe regarding the use of the Service and supersede all prior agreements and understandings.</p>

                    <h2>17. CONTACT INFORMATION</h2>
                    <div class="contact-info-box">
                        <p>If you have any questions about these Terms of Service, please contact us at:</p>
                        <p><strong>NeuraSafe</strong><br>
                        Email: support@neurasafe.io<br>
                        Address: BC-889514 26th floor, Amber Gem Tower, Ajman<br>
                        Phone: +971588110086</p>
                    </div>

                    <h2>18. ACKNOWLEDGMENT</h2>
                    <p>BY USING THE SERVICE, YOU ACKNOWLEDGE THAT YOU HAVE READ THESE TERMS OF SERVICE, UNDERSTAND THEM, AND AGREE TO BE BOUND BY THEM. YOU FURTHER ACKNOWLEDGE THAT YOU UNDERSTAND AND AGREE THAT NEURASAFE IS NOT RESPONSIBLE FOR ANY USER CONTENT, INCLUDING BUT NOT LIMITED TO CONTENT THAT CONTAINS INFORMATION ABOUT EXPLOSIVES, WEAPONS, OR OTHER DANGEROUS OR ILLEGAL MATERIALS OR ACTIVITIES.</p>

                    <div class="important-box">
                        <p><strong>IMPORTANT REMINDER:</strong> The creation, distribution, or use of content related to explosives, weapons, or other dangerous materials is strictly prohibited. Any such use may result in immediate account termination and reporting to appropriate authorities. Users are solely responsible for ensuring all content complies with applicable laws.</p>
                    </div>

                </div>
            </div>
            </div>
      </div>
   </div>

</div>


<!-- FAQ Section Start -->

<!-- <div class="tp_faq_section">
   <div class="container-1550">
      <div class="title-section">
         <h2>Frequently Asked <span>Questions</span></h2>
         <p>Choose a plan that fits your business needs and budget. No hidden fees no surprises-just straightforward pricing for powerful financial management</p>
      </div>
      <div class="accordion" id="faqAccordionManufacturing">

         <div class="accordion-item">
            <h2 class="accordion-header" id="headingOneManu">
               <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOneManu" aria-expanded="true" aria-controls="collapseOneManu">
                  What is oil & gas reporting automation?
               </button>
            </h2>
            <div id="collapseOneManu" class="accordion-collapse collapse show" aria-labelledby="headingOneManu" data-bs-parent="#faqAccordionManufacturing">
               <div class="accordion-body">
                  It means replacing manual reports with digital forms, faster submissions, and automatic organization of evidence. NeuraSafe supports clean, simple oil & gas reporting automation across all sites.
               </div>
            </div>
         </div>

         <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwoManu">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoManu" aria-expanded="false" aria-controls="collapseTwoManu">
                  Does NeuraSafe support ae digital checklists for oil and gas?
               </button>
            </h2>
            <div id="collapseTwoManu" class="accordion-collapse collapse" aria-labelledby="headingTwoManu" data-bs-parent="#faqAccordionManufacturing">
               <div class="accordion-body">
                  Yes. Field teams can complete checklists and upload evidence through mobile or WhatsApp, supporting ae digital checklists for oil and gas across rigs, refineries, and pipelines.
               </div>
            </div>
         </div>

         <div class="accordion-item">
            <h2 class="accordion-header" id="headingThreeManu">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreeManu" aria-expanded="false" aria-controls="collapseThreeManu">
                  Does NeuraSafe work with ae drilling operations workflow software?
               </button>
            </h2>
            <div id="collapseThreeManu" class="accordion-collapse collapse" aria-labelledby="headingThreeManu" data-bs-parent="#faqAccordionManufacturing">
               <div class="accordion-body">
                  NeuraSafe organizes safety tasks, reporting, and documentation for drilling activities, supporting ae drilling operations workflow software needs.
               </div>
            </div>
         </div>

         <div class="accordion-item">
            <h2 class="accordion-header" id="headingFourManu">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourManu" aria-expanded="false" aria-controls="collapseFourManu">
                  Can NeuraSafe help with ae oil and gas maintenance scheduling software tasks?
               </button>
            </h2>
            <div id="collapseFourManu" class="accordion-collapse collapse" aria-labelledby="headingFourManu" data-bs-parent="#faqAccordionManufacturing">
               <div class="accordion-body">
                  Yes. NeuraSafe tracks maintenance actions, photos, evidence, and timelines, supporting the workflows commonly handled in ae oil and gas maintenance scheduling software.
               </div>
            </div>
         </div>

         <div class="accordion-item">
            <h2 class="accordion-header" id="headingFiveManu">
               <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFiveManu" aria-expanded="false" aria-controls="collapseFiveManu">
                  How does NeuraSafe support ae refinery workflow software?
               </button>
            </h2>
            <div id="collapseFiveManu" class="accordion-collapse collapse" aria-labelledby="headingFiveManu" data-bs-parent="#faqAccordionManufacturing">
               <div class="accordion-body">
                  NeuraSafe helps refineries manage safety tasks, inspections, and documentation in one system, supporting ae refinery workflow software operations.
               </div>
            </div>
         </div>
      </div>
   </div>
</div> -->

<!-- FAQ Section Start -->

<!-- <div class="management-section why-neurasafe-sec-wrapper">
   <div class="container-1550 mx-auto">
      <div class="row align-items-center">
         <div class="col-12 col-md-7">
            <div class="tk-control-sec-content">
               <h2  class="">Keep Oil & Gas Safety Organized and Reliable</h2>
               <p  class="">Digitize inspections, automate safety documents, track incidents, and manage compliance across drilling sites, refineries, and pipelines with one simple platform.</p>
               <a href="contact-us.php" class="cus-primary-btn " >
                  <span class="btn-text">Book a Demo</span>
               </a>
            </div>
         </div>
         <div class="col-12 col-md-5">
            <div class="tp-why-neurasfe-sec-img " >
               <img src="assets/img/construction-btm-banner.png" alt=""  class="">
            </div>
         </div>
      </div>
   </div>
</div> -->

<?php include 'includes/footer.php'; ?>