<?php 
$page_title = "AI HSE Compliance Software Pricing & Plans | NeuraSafe";
$page_description = "Explore NeuraSafe pricing plans for AI-powered HSE compliance, safety automation, audits, and team management. Choose the right plan and scale with confidence.";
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
         padding: 300px 0 300px;
      }
      .pricing-middle-section {
         margin-top: -200px;
      }
      .pricing-top-section h1 {
         color: #fff;
         font-size: 70px;
      }
      .card-header h3 {
         color: #fff;
         font-size: 25px;
      }
      @media (max-width: 767px) {
         .pricing-top-section {
            padding: 200px 0 250px;
         }
         .pricing-top-section h1 {
            font-size: 40px;
         }
      }
    </style>

<div class="pricing-plan-section1">
   <div class="pricing-top-section">
      <div class="container-1550">
         <div class="text-center mb-5">
            <h1 class="fw-bold">Pricing Plan</h1>
         </div>
      </div>
   </div>
   <div class="pricing-middle-section pb-80">
      <div class="container-1550">
         <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                  <div class="card pricing-card">
                     <div class="card-header text-center">
                        <h3>Free Plan</h3>
                        <div class="price-tag">$0</div>
                        <p class="small opacity-75">Individuals exploring NeuraSafe, students, and small contractors with basic HSE needs.</p>
                     </div>
                     
                     <div class="card-scroll-content">
                        <div class="section-title">Included Features</div>
                        <ul class="feature-list">
                              <li><i class="fas fa-check"></i> AI-generated HSE documents (basic)</li>
                              <li><i class="fas fa-check"></i> Generic templates</li>
                              <li><i class="fas fa-check"></i> PDF export (NeuraSafe watermark)</li>
                              <li><i class="fas fa-check"></i> Basic document editor</li>
                              <li><i class="fas fa-check"></i> Single user Access</li>
                              <li><i class="fas fa-check"></i> Limited document history</li>
                        </ul>

                        <div class="section-title">What's NOT Included</div>
                        <ul class="feature-list opacity-50">
                              <li><i class="fas fa-times"></i> Training tracker</li>
                              <li><i class="fas fa-times"></i> Workspace</li>
                              <li><i class="fas fa-times"></i> Task management</li>
                              <li><i class="fas fa-times"></i> Advanced document controls</li>
                              <li><i class="fas fa-times"></i> Team access</li>
                        </ul>

                        <div class="section-title">Usage Limits</div>
                        <ul class="feature-list">
                              <li><i class="fas fa-check"></i> Documents per month: 5</li>
                              <li><i class="fas fa-check"></i> Max stored documents 10</li>
                              <li><i class="fas fa-check"></i> Job Safety Analysis (JSA): 2 per month</li>
                              <li><i class="fas fa-check"></i> Method Statement: 2 per month</li>
                              <li><i class="fas fa-check"></i> Permit to Work (PTW): 1 per month</li>
                              <li><i class="fas fa-times"></i> Risk Assessments: Not available</li>
                              <li><i class="fas fa-times"></i> Policies & Procedures: Not available</li>
                              <li><i class="fas fa-check"></i> Document history retention: 30 days</li>
                        </ul>
                     </div>

                     <div class="card-footer-action">
                        <a href="https://app.neurasafe.io/" target="_blank" class="cus-primary-btn">Start Free</a>
                     </div>
                  </div>
            </div>

            <div class="col-lg-4 col-md-6">
                  <div class="card pricing-card position-relative">
                     <div class="popular-badge">Most Popular</div>
                     <div class="card-header text-center">
                        <h3>Pro – Individual</h3>
                        <div class="price-tag">40% off $23 / month</div>
                        <p class="small opacity-75">HSE officers, consultants, and freelancers who require advanced document control.</p>
                     </div>

                     <div class="card-scroll-content">
                        <div class="section-title">Included Features</div>
                        <ul class="feature-list">
                              <li><i class="fas fa-check"></i> Unlimited document generation</li>
                              <li><i class="fas fa-check"></i> Advanced document controls</li>
                              <li><i class="fas fa-check"></i> No watermark PDF export</li>
                              <li><i class="fas fa-check"></i> Document history (longer retention)</li>
                              <li><i class="fas fa-check"></i> Training tracker (individual use)</li>
                              <li><i class="fas fa-check"></i> 1 User</li>
                              <li><i class="fas fa-check"></i> Priority support</li>
                        </ul>

                        <div class="section-title">Not Included</div>
                        <ul class="feature-list opacity-50">
                              <li><i class="fas fa-times"></i> Workspace</li>
                              <li><i class="fas fa-times"></i> Task management tools</li>
                              <li><i class="fas fa-times"></i> Multi-user collaboration</li>
                        </ul>

                        <div class="section-title">Usage Limits</div>
                        <ul class="feature-list">
                              <li><i class="fas fa-check"></i> Unlimited documents (-1 = unlimited)</li>
                              <li><i class="fas fa-check"></i> Unlimited categories (all -1)</li>
                              <li><i class="fas fa-check"></i> Unlimited regenerations</li>
                              <li><i class="fas fa-check"></i> 730-day document history retention</li>
                        </ul>
                     </div>

                     <div class="card-footer-action">
                        <a href="https://app.neurasafe.io/" target="_blank" class="cus-primary-btn">Upgrade Now</a>
                     </div>
                  </div>
            </div>

            <div class="col-lg-4 col-md-6">
                  <div class="card pricing-card">
                     <div class="card-header text-center">
                        <h3>Teams & Enterprise</h3>
                        <div class="price-tag">$89 / month</div>
                        <p class="small opacity-75">Companies, safety teams, growing organizations</p>
                     </div>

                     <div class="card-scroll-content">
                        <div class="section-title">Included Features</div>
                        <ul class="feature-list">
                              <li><i class="fas fa-plus"></i> Everything in Pro</li>
                              <li><i class="fas fa-check"></i> Workspace (shared environment)</li>
                              <li><i class="fas fa-check"></i> Multi-user access</li>
                              <li><i class="fas fa-check"></i> Role-based access (basic)</li>
                              <li><i class="fas fa-check"></i> Task Management (Assign/Track)</li>
                              <li><i class="fas fa-check"></i> Central document library</li>
                              <li><i class="fas fa-check"></i> Training tracker (team-wide)</li>
                              <li><i class="fas fa-check"></i> Activity visibility / Logs</li>
                              <li><i class="fas fa-check"></i> Priority support</li>
                        </ul>

                        <div class="section-title">Usage Limits</div>
                        <ul class="feature-list">
                              <li><i class="fas fa-check"></i> Documents, categories, and regenerations: Unlimited</li>
                              <li><i class="fas fa-check"></i> Users and workspaces: Unlimited</li>
                              <li><i class="fas fa-check"></i> Maximum users per workspace: 100</li>
                              <li><i class="fas fa-check"></i> Tasks per month: Unlimited</li>
                        </ul>
                     </div>

                     <div class="card-footer-action">
                        <a href="contact-us.php" class="cus-primary-btn">Contact Sales</a>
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