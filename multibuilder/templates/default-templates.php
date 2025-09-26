<?php
/**
 * FILE: templates/default-templates.php
 * Default templates for MultiBuilder Pro
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    die('Direct access not allowed');
}

/**
 * Get default templates for MultiBuilder
 */
function get_multibuilder_default_templates() {
    return array(
        'landing-page' => array(
            'name' => 'Landing Page',
            'type' => 'default',
            'category' => 'marketing',
            'description' => 'Professional landing page with hero section, features, and call-to-action',
            'created' => current_time('mysql'),
            'modified' => current_time('mysql'),
            'content' => get_landing_page_template()
        ),
        'contact-form' => array(
            'name' => 'Contact Form',
            'type' => 'default',
            'category' => 'forms',
            'description' => 'Complete contact form with company information',
            'created' => current_time('mysql'),
            'modified' => current_time('mysql'),
            'content' => get_contact_form_template()
        ),
        'pricing-table' => array(
            'name' => 'Pricing Table',
            'type' => 'default',
            'category' => 'business',
            'description' => 'Three-tier pricing table with features comparison',
            'created' => current_time('mysql'),
            'modified' => current_time('mysql'),
            'content' => get_pricing_table_template()
        ),
        'team-section' => array(
            'name' => 'Team Section',
            'type' => 'default',
            'category' => 'about',
            'description' => 'Team members showcase with photos and bios',
            'created' => current_time('mysql'),
            'modified' => current_time('mysql'),
            'content' => get_team_section_template()
        ),
        'testimonials' => array(
            'name' => 'Testimonials',
            'type' => 'default',
            'category' => 'social-proof',
            'description' => 'Customer testimonials with ratings and photos',
            'created' => current_time('mysql'),
            'modified' => current_time('mysql'),
            'content' => get_testimonials_template()
        )
    );
}

/**
 * Landing Page Template
 */
function get_landing_page_template() {
    return '
<div class="mb-container" style="max-width: 1200px; margin: 0 auto; padding: 0;">
    <!-- Hero Section -->
    <div class="mb-container" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center; padding: 80px 20px;">
        <h1 style="font-size: 48px; font-weight: bold; margin: 0 0 20px 0; line-height: 1.2;">Welcome to {{site_name}}</h1>
        <p style="font-size: 20px; margin: 0 0 30px 0; opacity: 0.9; max-width: 600px; margin-left: auto; margin-right: auto;">Create amazing websites with our powerful drag & drop editor. No coding required.</p>
        <a href="#features" class="mb-button" style="background-color: #ff6b6b; color: white; padding: 15px 40px; font-size: 18px; border-radius: 50px; text-decoration: none; display: inline-block; margin: 10px;">Get Started Free</a>
        <a href="#pricing" class="mb-button" style="background-color: transparent; color: white; padding: 15px 40px; font-size: 18px; border-radius: 50px; border: 2px solid white; text-decoration: none; display: inline-block; margin: 10px;">View Pricing</a>
    </div>

    <!-- Features Section -->
    <div id="features" class="mb-container" style="padding: 80px 20px; background-color: #f8f9fa;">
        <h2 style="text-align: center; font-size: 36px; margin: 0 0 50px 0; color: #333;">Why Choose Us?</h2>
        <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
            <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
                <div style="text-align: center; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <div style="width: 60px; height: 60px; background: #667eea; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 24px; color: white;">⚡</span>
                    </div>
                    <h3 style="font-size: 24px; margin: 0 0 15px 0; color: #333;">Fast & Easy</h3>
                    <p style="color: #666; line-height: 1.6; margin: 0;">Build your website in minutes with our intuitive drag & drop interface.</p>
                </div>
            </div>
            <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
                <div style="text-align: center; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <div style="width: 60px; height: 60px; background: #667eea; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 24px; color: white;">📱</span>
                    </div>
                    <h3 style="font-size: 24px; margin: 0 0 15px 0; color: #333;">Mobile Responsive</h3>
                    <p style="color: #666; line-height: 1.6; margin: 0;">Your website will look perfect on all devices automatically.</p>
                </div>
            </div>
            <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
                <div style="text-align: center; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <div style="width: 60px; height: 60px; background: #667eea; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 24px; color: white;">🎨</span>
                    </div>
                    <h3 style="font-size: 24px; margin: 0 0 15px 0; color: #333;">Customizable</h3>
                    <p style="color: #666; line-height: 1.6; margin: 0;">Unlimited customization options to match your brand perfectly.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="mb-container" style="background-color: #333; color: white; text-align: center; padding: 60px 20px;">
        <h2 style="font-size: 32px; margin: 0 0 20px 0;">Ready to Get Started?</h2>
        <p style="font-size: 18px; margin: 0 0 30px 0; opacity: 0.8;">Join thousands of satisfied customers today.</p>
        <a href="/contact" class="mb-button" style="background-color: #ff6b6b; color: white; padding: 15px 40px; font-size: 18px; border-radius: 50px; text-decoration: none; display: inline-block;">Start Your Free Trial</a>
    </div>
</div>';
}
/**
 * Contact Form Template
 */
function get_contact_form_template() {
    return '
<div class="mb-container" style="max-width: 800px; margin: 0 auto; padding: 40px 20px;">
    <h1 style="text-align: center; font-size: 36px; margin: 0 0 20px 0; color: #333;">Contact Us</h1>
    <p style="text-align: center; font-size: 18px; color: #666; margin: 0 0 40px 0;">We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.</p>
    
    <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
        <div class="mb-col-8" style="flex: 0 0 66.666%; max-width: 66.666%; padding: 0 15px;">
            <form style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Name *</label>
                    <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Email *</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Subject</label>
                    <input type="text" name="subject" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Message *</label>
                    <textarea name="message" required rows="5" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; resize: vertical;"></textarea>
                </div>
                <button type="submit" class="mb-button" style="background-color: #667eea; color: white; padding: 12px 30px; font-size: 16px; border: none; border-radius: 5px; cursor: pointer; width: 100%;">Send Message</button>
            </form>
        </div>
        
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px;">
            <div style="background: #f8f9fa; padding: 30px; border-radius: 10px; height: fit-content;">
                <h3 style="font-size: 20px; margin: 0 0 20px 0; color: #333;">Get in Touch</h3>
                
                <div style="margin-bottom: 20px; display: flex; align-items: center;">
                    <div style="width: 40px; height: 40px; background: #667eea; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                        <span style="color: white; font-size: 16px;">📧</span>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: #333;">Email</div>
                        <div style="color: #666;">{{admin_email}}</div>
                    </div>
                </div>
                
                <div style="margin-bottom: 20px; display: flex; align-items: center;">
                    <div style="width: 40px; height: 40px; background: #667eea; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                        <span style="color: white; font-size: 16px;">📞</span>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: #333;">Phone</div>
                        <div style="color: #666;">+1 (555) 123-4567</div>
                    </div>
                </div>
                
                <div style="margin-bottom: 20px; display: flex; align-items: center;">
                    <div style="width: 40px; height: 40px; background: #667eea; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                        <span style="color: white; font-size: 16px;">📍</span>
                    </div>
                    <div>
                        <div style="font-weight: 500; color: #333;">Address</div>
                        <div style="color: #666;">123 Business St<br>City, State 12345</div>
                    </div>
                </div>
                
                <div style="margin-top: 30px; padding: 20px; background: white; border-radius: 8px; text-align: center;">
                    <h4 style="margin: 0 0 10px 0; color: #333; font-size: 16px;">Business Hours</h4>
                    <div style="color: #666; font-size: 14px; line-height: 1.6;">
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday: 10:00 AM - 4:00 PM<br>
                        Sunday: Closed
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Contact Section -->
    <div style="margin-top: 50px; padding: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; text-align: center; color: white;">
        <h2 style="font-size: 28px; margin: 0 0 15px 0;">Need Immediate Help?</h2>
        <p style="font-size: 16px; margin: 0 0 25px 0; opacity: 0.9;">Our support team is available 24/7 to assist you with any questions or concerns.</p>
        <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            <a href="tel:+15551234567" class="mb-button" style="background-color: rgba(255,255,255,0.2); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; border: 1px solid rgba(255,255,255,0.3);">📞 Call Now</a>
            <a href="mailto:{{admin_email}}" class="mb-button" style="background-color: rgba(255,255,255,0.2); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; border: 1px solid rgba(255,255,255,0.3);">📧 Email Us</a>
            <a href="#" class="mb-button" style="background-color: rgba(255,255,255,0.2); color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; border: 1px solid rgba(255,255,255,0.3);">💬 Live Chat</a>
        </div>
    </div>
</div>';
}
/**
 * Pricing Table Template
 */
function get_pricing_table_template() {
    return '
<div class="mb-container" style="max-width: 1200px; margin: 0 auto; padding: 60px 20px;">
    <h1 style="text-align: center; font-size: 36px; margin: 0 0 20px 0; color: #333;">Choose Your Plan</h1>
    <p style="text-align: center; font-size: 18px; color: #666; margin: 0 0 50px 0; max-width: 600px; margin-left: auto; margin-right: auto;">Select the perfect plan for your needs. All plans include our core features with no hidden fees.</p>
    
    <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px; align-items: stretch;">
        <!-- Basic Plan -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border: 2px solid #e9ecef; border-radius: 10px; padding: 30px; text-align: center; height: 100%; display: flex; flex-direction: column;">
                <h3 style="font-size: 24px; margin: 0 0 10px 0; color: #333;">Basic</h3>
                <div style="font-size: 48px; font-weight: bold; color: #667eea; margin: 20px 0;">$9<span style="font-size: 18px; color: #666;">/mo</span></div>
                <p style="color: #666; margin: 0 0 30px 0;">Perfect for personal projects</p>
                
                <ul style="list-style: none; padding: 0; margin: 0 0 30px 0; flex-grow: 1;">
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ 5 Projects</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ 10GB Storage</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ Basic Templates</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ Email Support</li>
                    <li style="padding: 10px 0; color: #999;">✗ Custom Domain</li>
                    <li style="padding: 10px 0; color: #999;">✗ Advanced Features</li>
                </ul>
                
                <a href="#" class="mb-button" style="background-color: #667eea; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: block; margin-top: auto;">Get Started</a>
            </div>
        </div>
        
        <!-- Pro Plan -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border: 2px solid #667eea; border-radius: 10px; padding: 30px; text-align: center; height: 100%; display: flex; flex-direction: column; position: relative; transform: scale(1.05);">
                <div style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: #667eea; color: white; padding: 5px 20px; border-radius: 20px; font-size: 12px; font-weight: bold;">POPULAR</div>
                <h3 style="font-size: 24px; margin: 0 0 10px 0; color: #333;">Pro</h3>
                <div style="font-size: 48px; font-weight: bold; color: #667eea; margin: 20px 0;">$29<span style="font-size: 18px; color: #666;">/mo</span></div>
                <p style="color: #666; margin: 0 0 30px 0;">Best for growing businesses</p>
                
                <ul style="list-style: none; padding: 0; margin: 0 0 30px 0; flex-grow: 1;">
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ 25 Projects</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ 100GB Storage</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ All Templates</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ Priority Support</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ Custom Domain</li>
                    <li style="padding: 10px 0; color: #333;">✓ Advanced Features</li>
                </ul>
                
                <a href="#" class="mb-button" style="background-color: #667eea; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: block; margin-top: auto;">Get Started</a>
            </div>
        </div>
        
        <!-- Enterprise Plan -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border: 2px solid #e9ecef; border-radius: 10px; padding: 30px; text-align: center; height: 100%; display: flex; flex-direction: column;">
                <h3 style="font-size: 24px; margin: 0 0 10px 0; color: #333;">Enterprise</h3>
                <div style="font-size: 48px; font-weight: bold; color: #667eea; margin: 20px 0;">$99<span style="font-size: 18px; color: #666;">/mo</span></div>
                <p style="color: #666; margin: 0 0 30px 0;">For large organizations</p>
                
                <ul style="list-style: none; padding: 0; margin: 0 0 30px 0; flex-grow: 1;">
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ Unlimited Projects</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ 1TB Storage</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ All Templates</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ 24/7 Phone Support</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #f1f3f4; color: #333;">✓ Multiple Domains</li>
                    <li style="padding: 10px 0; color: #333;">✓ White Label</li>
                </ul>
                
                <a href="#" class="mb-button" style="background-color: #667eea; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: block; margin-top: auto;">Contact Sales</a>
            </div>
        </div>
    </div>
    
    <!-- Features Comparison -->
    <div style="margin-top: 60px; background: white; border-radius: 15px; padding: 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; font-size: 28px; margin: 0 0 30px 0; color: #333;">Feature Comparison</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; margin: 0;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 15px; text-align: left; border-bottom: 1px solid #e9ecef;">Feature</th>
                        <th style="padding: 15px; text-align: center; border-bottom: 1px solid #e9ecef;">Basic</th>
                        <th style="padding: 15px; text-align: center; border-bottom: 1px solid #e9ecef;">Pro</th>
                        <th style="padding: 15px; text-align: center; border-bottom: 1px solid #e9ecef;">Enterprise</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 12px 15px; border-bottom: 1px solid #f1f3f4;">Projects</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">5</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">25</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">Unlimited</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 15px; border-bottom: 1px solid #f1f3f4;">Storage</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">10GB</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">100GB</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">1TB</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 15px; border-bottom: 1px solid #f1f3f4;">Templates</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">Basic</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">All</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">All + Custom</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 15px; border-bottom: 1px solid #f1f3f4;">Support</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">Email</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">Priority</td>
                        <td style="padding: 12px 15px; text-align: center; border-bottom: 1px solid #f1f3f4;">24/7 Phone</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- FAQ Section -->
    <div style="text-align: center; margin-top: 40px; padding: 30px; background: #f8f9fa; border-radius: 10px;">
        <h3 style="font-size: 20px; margin: 0 0 15px 0; color: #333;">Need a Custom Solution?</h3>
        <p style="color: #666; margin: 0 0 20px 0;">Contact us for enterprise pricing and custom features tailored to your organization.</p>
        <a href="/contact" class="mb-button" style="background-color: #28a745; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none;">Contact Us</a>
    </div>
</div>';
}
/**
 * Team Section Template
 */
function get_team_section_template() {
    return '
<div class="mb-container" style="max-width: 1200px; margin: 0 auto; padding: 60px 20px;">
    <h1 style="text-align: center; font-size: 36px; margin: 0 0 20px 0; color: #333;">Meet Our Team</h1>
    <p style="text-align: center; font-size: 18px; color: #666; margin: 0 0 50px 0; max-width: 600px; margin-left: auto; margin-right: auto;">We are a passionate team of professionals dedicated to creating amazing digital experiences.</p>
    
    <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
        <!-- Team Member 1 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
            <div style="background: white; border-radius: 10px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                <img src="https://via.placeholder.com/150x150/667eea/ffffff?text=JD" alt="John Doe" style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 20px; object-fit: cover; border: 4px solid #f8f9fa;">
                <h3 style="font-size: 24px; margin: 0 0 5px 0; color: #333;">John Doe</h3>
                <p style="color: #667eea; font-weight: 500; margin: 0 0 15px 0;">CEO & Founder</p>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0;">John has over 15 years of experience in web development and leads our team with passion and innovation.</p>
                <div style="display: flex; justify-content: center; gap: 10px;">
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">📧</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">💼</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">🐦</a>
                </div>
            </div>
        </div>
        
        <!-- Team Member 2 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
            <div style="background: white; border-radius: 10px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                <img src="https://via.placeholder.com/150x150/764ba2/ffffff?text=JS" alt="Jane Smith" style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 20px; object-fit: cover; border: 4px solid #f8f9fa;">
                <h3 style="font-size: 24px; margin: 0 0 5px 0; color: #333;">Jane Smith</h3>
                <p style="color: #667eea; font-weight: 500; margin: 0 0 15px 0;">Lead Designer</p>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0;">Jane creates beautiful and user-friendly designs that make our platform intuitive and enjoyable to use.</p>
                <div style="display: flex; justify-content: center; gap: 10px;">
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">📧</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">💼</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">🎨</a>
                </div>
            </div>
        </div>
        
        <!-- Team Member 3 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
            <div style="background: white; border-radius: 10px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                <img src="https://via.placeholder.com/150x150/ff6b6b/ffffff?text=MJ" alt="Mike Johnson" style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 20px; object-fit: cover; border: 4px solid #f8f9fa;">
                <h3 style="font-size: 24px; margin: 0 0 5px 0; color: #333;">Mike Johnson</h3>
                <p style="color: #667eea; font-weight: 500; margin: 0 0 15px 0;">Senior Developer</p>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0;">Mike brings technical expertise and ensures our platform runs smoothly and efficiently for all users.</p>
                <div style="display: flex; justify-content: center; gap: 10px;">
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">📧</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">💼</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">⚡</a>
                </div>
            </div>
        </div>
        
        <!-- Team Member 4 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
            <div style="background: white; border-radius: 10px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                <img src="https://via.placeholder.com/150x150/28a745/ffffff?text=SB" alt="Sarah Brown" style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 20px; object-fit: cover; border: 4px solid #f8f9fa;">
                <h3 style="font-size: 24px; margin: 0 0 5px 0; color: #333;">Sarah Brown</h3>
                <p style="color: #667eea; font-weight: 500; margin: 0 0 15px 0;">Marketing Manager</p>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0;">Sarah handles all our marketing efforts and helps spread the word about our amazing platform.</p>
                <div style="display: flex; justify-content: center; gap: 10px;">
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">📧</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">💼</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">📈</a>
                </div>
            </div>
        </div>
        
        <!-- Team Member 5 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
            <div style="background: white; border-radius: 10px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                <img src="https://via.placeholder.com/150x150/ffc107/ffffff?text=DW" alt="David Wilson" style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 20px; object-fit: cover; border: 4px solid #f8f9fa;">
                <h3 style="font-size: 24px; margin: 0 0 5px 0; color: #333;">David Wilson</h3>
                <p style="color: #667eea; font-weight: 500; margin: 0 0 15px 0;">Support Specialist</p>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0;">David provides exceptional customer support and ensures every user has a great experience with our platform.</p>
                <div style="display: flex; justify-content: center; gap: 10px;">
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">📧</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">💼</a>
                    <a href="#" style="color: #667eea; font-size: 20px; text-decoration: none;">🎧</a>
                </div>
            </div>
        </div>
        
        <!-- Join Us -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 40px;">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; padding: 30px; text-align: center; color: white; display: flex; flex-direction: column; justify-content: center; min-height: 400px;">
                <div style="font-size: 60px; margin: 0 0 20px 0;">👋</div>
                <h3 style="font-size: 24px; margin: 0 0 15px 0;">Join Our Team</h3>
                <p style="opacity: 0.9; line-height: 1.6; margin: 0 0 20px 0;">We\'re always looking for talented individuals to join our growing team.</p>
                <a href="/careers" class="mb-button" style="background-color: white; color: #667eea; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: 500;">View Open Positions</a>
            </div>
        </div>
    </div>
    
    <!-- Company Values -->
    <div style="margin-top: 60px; padding: 50px 30px; background: #f8f9fa; border-radius: 15px;">
        <h2 style="text-align: center; font-size: 28px; margin: 0 0 40px 0; color: #333;">Our Values</h2>
        <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 30px; text-align: center;">
                <div style="font-size: 40px; margin-bottom: 15px;">🚀</div>
                <h4 style="font-size: 18px; margin: 0 0 10px 0; color: #333;">Innovation</h4>
                <p style="color: #666; font-size: 14px; margin: 0;">We constantly push boundaries to deliver cutting-edge solutions.</p>
            </div>
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 30px; text-align: center;">
                <div style="font-size: 40px; margin-bottom: 15px;">🤝</div>
                <h4 style="font-size: 18px; margin: 0 0 10px 0; color: #333;">Collaboration</h4>
                <p style="color: #666; font-size: 14px; margin: 0;">We believe great things happen when we work together.</p>
            </div>
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 30px; text-align: center;">
                <div style="font-size: 40px; margin-bottom: 15px;">💯</div>
                <h4 style="font-size: 18px; margin: 0 0 10px 0; color: #333;">Excellence</h4>
                <p style="color: #666; font-size: 14px; margin: 0;">We strive for excellence in everything we do.</p>
            </div>
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 30px; text-align: center;">
                <div style="font-size: 40px; margin-bottom: 15px;">❤️</div>
                <h4 style="font-size: 18px; margin: 0 0 10px 0; color: #333;">Passion</h4>
                <p style="color: #666; font-size: 14px; margin: 0;">We love what we do and it shows in our work.</p>
            </div>
        </div>
    </div>
</div>';
}
/**
 * Testimonials Template
 */
function get_testimonials_template() {
    return '
<div class="mb-container" style="max-width: 1200px; margin: 0 auto; padding: 60px 20px;">
    <h1 style="text-align: center; font-size: 36px; margin: 0 0 20px 0; color: #333;">What Our Customers Say</h1>
    <p style="text-align: center; font-size: 18px; color: #666; margin: 0 0 50px 0; max-width: 600px; margin-left: auto; margin-right: auto;">Don\'t just take our word for it. Here\'s what real customers have to say about their experience with {{site_name}}.</p>
    
    <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
        <!-- Testimonial 1 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                <div style="display: flex; margin-bottom: 15px;">
                    <span style="color: #ffc107; font-size: 20px;">★★★★★</span>
                </div>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0; flex-grow: 1; font-style: italic;">"This platform has completely transformed how we build websites. The drag and drop interface is intuitive and the results are professional. Highly recommended!"</p>
                <div style="display: flex; align-items: center;">
                    <img src="https://via.placeholder.com/50x50/667eea/ffffff?text=AC" alt="Alice Cooper" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover;">
                    <div>
                        <div style="font-weight: 500; color: #333;">Alice Cooper</div>
                        <div style="color: #666; font-size: 14px;">CEO, TechStart Inc.</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 2 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                <div style="display: flex; margin-bottom: 15px;">
                    <span style="color: #ffc107; font-size: 20px;">★★★★★</span>
                </div>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0; flex-grow: 1; font-style: italic;">"Amazing tool! We built our entire website in just a few hours. The templates are beautiful and the customization options are endless."</p>
                <div style="display: flex; align-items: center;">
                    <img src="https://via.placeholder.com/50x50/764ba2/ffffff?text=BT" alt="Bob Thompson" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover;">
                    <div>
                        <div style="font-weight: 500; color: #333;">Bob Thompson</div>
                        <div style="color: #666; font-size: 14px;">Freelance Designer</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 3 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                <div style="display: flex; margin-bottom: 15px;">
                    <span style="color: #ffc107; font-size: 20px;">★★★★★</span>
                </div>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0; flex-grow: 1; font-style: italic;">"The customer support is outstanding. Whenever I had questions, the team responded quickly and helped me solve any issues."</p>
                <div style="display: flex; align-items: center;">
                    <img src="https://via.placeholder.com/50x50/ff6b6b/ffffff?text=CM" alt="Carol Martinez" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover;">
                    <div>
                        <div style="font-weight: 500; color: #333;">Carol Martinez</div>
                        <div style="color: #666; font-size: 14px;">Small Business Owner</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 4 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                <div style="display: flex; margin-bottom: 15px;">
                    <span style="color: #ffc107; font-size: 20px;">★★★★☆</span>
                </div>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0; flex-grow: 1; font-style: italic;">"Great platform with lots of features. The learning curve is minimal and the results look very professional. Worth every penny!"</p>
                <div style="display: flex; align-items: center;">
                    <img src="https://via.placeholder.com/50x50/28a745/ffffff?text=DL" alt="Daniel Lee" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover;">
                    <div>
                        <div style="font-weight: 500; color: #333;">Daniel Lee</div>
                        <div style="color: #666; font-size: 14px;">Marketing Manager</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 5 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                <div style="display: flex; margin-bottom: 15px;">
                    <span style="color: #ffc107; font-size: 20px;">★★★★★</span>
                </div>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0; flex-grow: 1; font-style: italic;">"I\'ve tried many website builders, but this one stands out. The quality of templates and ease of use is unmatched."</p>
                <div style="display: flex; align-items: center;">
                    <img src="https://via.placeholder.com/50x50/ffc107/ffffff?text=EG" alt="Emma Garcia" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover;">
                    <div>
                        <div style="font-weight: 500; color: #333;">Emma Garcia</div>
                        <div style="color: #666; font-size: 14px;">Web Developer</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 6 -->
        <div class="mb-col-4" style="flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; margin-bottom: 30px;">
            <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); height: 100%; display: flex; flex-direction: column;">
                <div style="display: flex; margin-bottom: 15px;">
                    <span style="color: #ffc107; font-size: 20px;">★★★★★</span>
                </div>
                <p style="color: #666; line-height: 1.6; margin: 0 0 20px 0; flex-grow: 1; font-style: italic;">"Perfect for our agency. We can quickly prototype and deliver high-quality websites to our clients. Game changer!"</p>
                <div style="display: flex; align-items: center;">
                    <img src="https://via.placeholder.com/50x50/dc3545/ffffff?text=FR" alt="Frank Rodriguez" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover;">
                    <div>
                        <div style="font-weight: 500; color: #333;">Frank Rodriguez</div>
                        <div style="color: #666; font-size: 14px;">Agency Owner</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Section -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 50px 30px; margin-top: 50px; text-align: center; color: white;">
        <h2 style="font-size: 28px; margin: 0 0 30px 0;">Trusted by Thousands</h2>
        <div class="mb-row" style="display: flex; flex-wrap: wrap; margin: 0 -15px;">
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 20px;">
                <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">50K+</div>
                <div style="opacity: 0.9;">Happy Customers</div>
            </div>
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 20px;">
                <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">100K+</div>
                <div style="opacity: 0.9;">Websites Created</div>
            </div>
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 20px;">
                <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">4.9/5</div>
                <div style="opacity: 0.9;">Average Rating</div>
            </div>
            <div class="mb-col-3" style="flex: 0 0 25%; max-width: 25%; padding: 0 15px; margin-bottom: 20px;">
                <div style="font-size: 36px; font-weight: bold; margin-bottom: 10px;">24/7</div>
                <div style="opacity: 0.9;">Support Available</div>
            </div>
        </div>
    </div>
    
    <!-- CTA Section -->
    <div style="text-align: center; margin-top: 50px; padding: 40px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h2 style="font-size: 28px; margin: 0 0 15px 0; color: #333;">Ready to Join Our Happy Customers?</h2>
        <p style="font-size: 16px; color: #666; margin: 0 0 25px 0;">Start building your dream website today with our powerful platform.</p>
        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
            <a href="#" class="mb-button" style="background-color: #667eea; color: white; padding: 15px 30px; border-radius: 25px; text-decoration: none; font-weight: 500;">Start Free Trial</a>
            <a href="#" class="mb-button" style="background-color: transparent; color: #667eea; padding: 15px 30px; border-radius: 25px; text-decoration: none; border: 2px solid #667eea; font-weight: 500;">View Demo</a>
        </div>
    </div>
</div>';
}

/**
 * Get template by slug
 */
function get_multibuilder_template_by_slug($slug) {
    $templates = get_multibuilder_default_templates();
    return isset($templates[$slug]) ? $templates[$slug] : false;
}

/**
 * Get templates by category
 */
function get_multibuilder_templates_by_category($category) {
    $templates = get_multibuilder_default_templates();
    $filtered = array();
    
    foreach ($templates as $slug => $template) {
        if ($template['category'] === $category) {
            $filtered[$slug] = $template;
        }
    }
    
    return $filtered;
}

/**
 * Get all template categories
 */
function get_multibuilder_template_categories() {
    return array(
        'marketing' => __('Marketing', 'multibuilder'),
        'forms' => __('Forms', 'multibuilder'),
        'business' => __('Business', 'multibuilder'),
        'about' => __('About', 'multibuilder'),
        'social-proof' => __('Social Proof', 'multibuilder')
    );
}

/**
 * Process template variables in content
 */
function process_multibuilder_template_variables($content) {
    $variables = array(
        '{{site_name}}' => get_bloginfo('name'),
        '{{site_description}}' => get_bloginfo('description'),
        '{{site_url}}' => get_site_url(),
        '{{page_title}}' => get_the_title(),
        '{{current_year}}' => date('Y'),
        '{{current_date}}' => date(get_option('date_format')),
        '{{admin_email}}' => get_option('admin_email'),
        '{{site_tagline}}' => get_bloginfo('description'),
        '{{wp_version}}' => get_bloginfo('version')
    );

    return str_replace(array_keys($variables), array_values($variables), $content);
}

/**
 * Validate template content
 */
function validate_multibuilder_template($content) {
    // Basic validation
    if (empty($content)) {
        return new WP_Error('empty_content', 'Template content cannot be empty');
    }
    
    // Check for malicious scripts
    if (preg_match('/<script[^>]*>.*?<\/script>/is', $content)) {
        return new WP_Error('script_detected', 'Script tags are not allowed in templates');
    }
    
    // Check for PHP code
    if (preg_match('/<\?php.*?\?>/is', $content)) {
        return new WP_Error('php_detected', 'PHP code is not allowed in templates');
    }
    
    return true;
}

/**
 * Sanitize template content
 */
function sanitize_multibuilder_template($content) {
    // Allow specific HTML tags and attributes
    $allowed_tags = array(
        'div' => array(
            'class' => array(),
            'style' => array(),
            'id' => array(),
            'data-*' => array()
        ),
        'p' => array(
            'class' => array(),
            'style' => array()
        ),
        'h1' => array(
            'class' => array(),
            'style' => array()
        ),
        'h2' => array(
            'class' => array(),
            'style' => array()
        ),
        'h3' => array(
            'class' => array(),
            'style' => array()
        ),
        'h4' => array(
            'class' => array(),
            'style' => array()
        ),
        'h5' => array(
            'class' => array(),
            'style' => array()
        ),
        'h6' => array(
            'class' => array(),
            'style' => array()
        ),
        'img' => array(
            'src' => array(),
            'alt' => array(),
            'class' => array(),
            'style' => array(),
            'width' => array(),
            'height' => array()
        ),
        'a' => array(
            'href' => array(),
            'class' => array(),
            'style' => array(),
            'target' => array(),
            'rel' => array()
        ),
        'span' => array(
            'class' => array(),
            'style' => array()
        ),
        'strong' => array(
            'class' => array(),
            'style' => array()
        ),
        'em' => array(
            'class' => array(),
            'style' => array()
        ),
        'ul' => array(
            'class' => array(),
            'style' => array()
        ),
        'ol' => array(
            'class' => array(),
            'style' => array()
        ),
        'li' => array(
            'class' => array(),
            'style' => array()
        ),
        'br' => array(),
        'hr' => array(
            'class' => array(),
            'style' => array()
        ),
        'table' => array(
            'class' => array(),
            'style' => array()
        ),
        'thead' => array(
            'class' => array(),
            'style' => array()
        ),
        'tbody' => array(
            'class' => array(),
            'style' => array()
        ),
        'tr' => array(
            'class' => array(),
            'style' => array()
        ),
        'th' => array(
            'class' => array(),
            'style' => array(),
            'colspan' => array(),
            'rowspan' => array()
        ),
        'td' => array(
            'class' => array(),
            'style' => array(),
            'colspan' => array(),
            'rowspan' => array()
        ),
        'form' => array(
            'class' => array(),
            'style' => array(),
            'method' => array(),
            'action' => array()
        ),
        'input' => array(
            'type' => array(),
            'name' => array(),
            'value' => array(),
            'placeholder' => array(),
            'class' => array(),
            'style' => array(),
            'required' => array(),
            'id' => array()
        ),
        'textarea' => array(
            'name' => array(),
            'placeholder' => array(),
            'class' => array(),
            'style' => array(),
            'required' => array(),
            'rows' => array(),
            'cols' => array(),
            'id' => array()
        ),
        'select' => array(
            'name' => array(),
            'class' => array(),
            'style' => array(),
            'required' => array(),
            'id' => array()
        ),
        'option' => array(
            'value' => array(),
            'selected' => array()
        ),
        'label' => array(
            'for' => array(),
            'class' => array(),
            'style' => array()
        ),
        'button' => array(
            'type' => array(),
            'class' => array(),
            'style' => array(),
            'onclick' => array()
        )
    );
    
    return wp_kses($content, $allowed_tags);
}

/**
 * Get template preview image URL
 */
function get_multibuilder_template_preview($template_slug) {
    $preview_images = array(
        'landing-page' => MULTIBUILDER_PLUGIN_URL . 'assets/previews/landing-page.jpg',
        'contact-form' => MULTIBUILDER_PLUGIN_URL . 'assets/previews/contact-form.jpg',
        'pricing-table' => MULTIBUILDER_PLUGIN_URL . 'assets/previews/pricing-table.jpg',
        'team-section' => MULTIBUILDER_PLUGIN_URL . 'assets/previews/team-section.jpg',
        'testimonials' => MULTIBUILDER_PLUGIN_URL . 'assets/previews/testimonials.jpg'
    );
    
    return isset($preview_images[$template_slug]) ? $preview_images[$template_slug] : MULTIBUILDER_PLUGIN_URL . 'assets/previews/default.jpg';
}

/**
 * Export templates to JSON format
 */
function export_multibuilder_templates($template_slugs = array()) {
    $all_templates = get_multibuilder_default_templates();
    
    if (empty($template_slugs)) {
        $templates_to_export = $all_templates;
    } else {
        $templates_to_export = array();
        foreach ($template_slugs as $slug) {
            if (isset($all_templates[$slug])) {
                $templates_to_export[$slug] = $all_templates[$slug];
            }
        }
    }
    
    return json_encode($templates_to_export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

/**
 * Import templates from JSON data
 */
function import_multibuilder_templates($json_data, $overwrite = false) {
    $imported_templates = json_decode($json_data, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return new WP_Error('invalid_json', 'Invalid JSON data provided');
    }
    
    if (!is_array($imported_templates)) {
        return new WP_Error('invalid_format', 'Invalid template format');
    }
    
    $current_templates = get_option('multibuilder_templates', array());
    $imported_count = 0;
    $skipped_count = 0;
    
    foreach ($imported_templates as $slug => $template_data) {
        // Validate template data structure
        if (!isset($template_data['name']) || !isset($template_data['content'])) {
            continue;
        }
        
        // Check if template already exists
        if (isset($current_templates[$slug]) && !$overwrite) {
            $skipped_count++;
            continue;
        }
        
        // Sanitize template content
        $template_data['content'] = sanitize_multibuilder_template($template_data['content']);
        
        // Validate template content
        $validation = validate_multibuilder_template($template_data['content']);
        if (is_wp_error($validation)) {
            continue;
        }
        
        // Add timestamps
        if (!isset($template_data['created'])) {
            $template_data['created'] = current_time('mysql');
        }
        $template_data['modified'] = current_time('mysql');
        
        // Set type if not specified
        if (!isset($template_data['type'])) {
            $template_data['type'] = 'imported';
        }
        
        $current_templates[$slug] = $template_data;
        $imported_count++;
    }
    
    update_option('multibuilder_templates', $current_templates);
    
    return array(
        'imported' => $imported_count,
        'skipped' => $skipped_count,
        'total' => count($imported_templates)
    );
}