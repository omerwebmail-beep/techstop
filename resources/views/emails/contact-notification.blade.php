<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Submission - TechStop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8fafc; }
        .container { max-width: 650px; margin: 0 auto; background: #ffffff; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #334F96, #4a67c4); padding: 30px; text-align: center; position: relative; }
        .header::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 20px; background: linear-gradient(45deg, transparent 49%, #334F96 50%, transparent 51%); }
        .alert-badge { background: #ff6b6b; color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; margin-bottom: 15px; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        .header-title { color: white; font-size: 28px; font-weight: 700; margin-bottom: 10px; }
        .header-subtitle { color: rgba(255,255,255,0.9); font-size: 16px; }
        .content { padding: 40px; }
        .priority-banner { background: linear-gradient(90deg, #334F96, #4a67c4); color: white; padding: 15px 25px; border-radius: 12px; margin-bottom: 30px; text-align: center; font-weight: 600; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 30px 0; }
        .contact-item { background: linear-gradient(135deg, #f8fafc, #e2e8f0); padding: 25px; border-radius: 16px; border-top: 4px solid #334F96; transition: transform 0.3s; }
        .contact-item:hover { transform: translateY(-2px); }
        .contact-label { font-size: 12px; font-weight: 700; color: #718096; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .contact-value { font-size: 16px; font-weight: 600; color: #1a202c; }
        .contact-value a { color: #334F96; text-decoration: none; }
        .message-section { background: linear-gradient(135deg, #f7fafc, #edf2f7); border-radius: 20px; padding: 30px; margin: 30px 0; border-left: 6px solid #334F96; }
        .message-header { display: flex; align-items: center; margin-bottom: 20px; }
        .message-icon { width: 50px; height: 50px; background: #334F96; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; }
        .message-title { font-size: 22px; font-weight: 700; color: #1a202c; }
        .message-content { background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; line-height: 1.7; color: #4a5568; white-space: pre-wrap; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .timestamp { background: #1a202c; color: #a0aec0; padding: 20px; text-align: center; border-radius: 12px; margin: 30px 0; }
        .timestamp-icon { font-size: 20px; margin-right: 10px; }
        .action-buttons { text-align: center; margin: 40px 0; }
        .btn { display: inline-block; padding: 15px 30px; background: #334F96; color: white; text-decoration: none; border-radius: 25px; font-weight: 600; margin: 0 10px; transition: all 0.3s; }
        .btn:hover { background: #2a4080; transform: translateY(-2px); }
        .btn-secondary { background: #718096; }
        .btn-secondary:hover { background: #4a5568; }
        .footer { background: #1a202c; color: #a0aec0; padding: 40px 30px; text-align: center; }
        .footer-logo { color: #334F96; font-size: 24px; font-weight: 700; margin-bottom: 20px; }
        .footer-text { font-size: 14px; line-height: 1.6; }
        .urgent { background: linear-gradient(135deg, #fed7d7, #feb2b2) !important; border-top-color: #e53e3e !important; }
        .urgent .contact-label { color: #c53030; }
        @media (max-width: 600px) {
            .contact-grid { grid-template-columns: 1fr; gap: 15px; }
            .content { padding: 25px 20px; }
            .message-section { padding: 20px; }
            .action-buttons .btn { display: block; margin: 10px 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="alert-badge">🚨 NEW SUBMISSION</div>
            <h1 class="header-title">Contact Alert</h1>
            <p class="header-subtitle">A new inquiry has been received through your website</p>
        </div>
        
        <div class="content">
            @if($contact->subject == 'Technical Support')
            <div class="priority-banner">
                ⚡ HIGH PRIORITY - Technical Support Request
            </div>
            @endif
            
            <div class="contact-grid">
                <div class="contact-item">
                    <div class="contact-label">👤 Full Name</div>
                    <div class="contact-value">{{ $contact->name }}</div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-label">📧 Email Address</div>
                    <div class="contact-value">
                        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-label">📱 Phone Number</div>
                    <div class="contact-value">{{ $contact->phone ?? 'Not provided' }}</div>
                </div>
                
                <div class="contact-item {{ $contact->subject == 'Technical Support' ? 'urgent' : '' }}">
                    <div class="contact-label">🏷️ Subject Category</div>
                    <div class="contact-value">{{ $contact->subject }}</div>
                </div>
            </div>
            
            <div class="message-section">
                <div class="message-header">
                    <div class="message-icon">
                        <span style="color: white; font-size: 24px;">💬</span>
                    </div>
                    <div class="message-title">Message Content</div>
                </div>
                
                <div class="message-content">{{ $contact->message }}</div>
            </div>
            
            <div class="timestamp">
                <span class="timestamp-icon">🕐</span>
                <strong>Received:</strong> {{ $contact->created_at->format('l, F j, Y \a\t g:i A T') }}
            </div>
            
            <div class="action-buttons">
                <a href="mailto:{{ $contact->email }}" class="btn">📧 Reply Now</a>
                <a href="tel:{{ $contact->phone }}" class="btn btn-secondary">📞 Call Client</a>
            </div>
        </div>
        
        <div class="footer">
            <div class="footer-logo">TECHSTOP</div>
            <p class="footer-text">
                Contact Management System<br>
                This is an automated notification from your website contact form<br>
                <small>© 2024 TechStop. All rights reserved.</small>
            </p>
        </div>
    </div>
</body>
</html>