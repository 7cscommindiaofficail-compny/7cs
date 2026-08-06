<?php
// Case studies data array with custom routing
$caseStudies = [
    1 => [
        'id' => 1,
        'title' => 'orient electric',
        'image' => 'orient-electric/orient-logo.jpeg?w=1200&h=600&fit=crop',
        'short_description' => 'Delivered 25,000 customized Diwali boxes for Orient Electric in just 10 days, ensuring 100% on-time completion and zero defects.',
       
        'route' => '/orient-electric.php'  // Custom route for ID 1
    ],
    
   2 => [
    'id' => 2,
    'title' => 'AM/NS India',
        'image' => 'amns/amns.webp?w=1200&h=600&fit=crop',
    'short_description' => 'Executed a multi-city BTL brochure campaign distributing 13,000 corporate brochures across six major Indian cities with seamless coordination and timely delivery.',
    
    'route' => '/amns.php'  // Custom route for ID 2
],


];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Studies - Your Agency</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f9fafb;
        }

        .header {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            padding: 60px 0;
            text-align: center;
        }

        .header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .case-studies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .case-study-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .case-study-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .card-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .card-content {
            padding: 25px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .card-client {
            font-size: 0.9rem;
            color: #2563eb;
            font-weight: 500;
            margin-bottom: 15px;
            display: block;
        }

        .card-description {
            font-size: 1rem;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .read-more {
            display: inline-block;
            color: #2563eb;
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .read-more:hover {
            color: #1d4ed8;
        }

        .read-more::after {
            content: " →";
        }

        footer {
            background: #1a1a1a;
            color: #fff;
            text-align: center;
            padding: 30px 0;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .header p {
                font-size: 1rem;
            }

            .case-studies-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <img src="Case Studies.webp" style="width:100%;height:auto;margin-top:114px;" alt="Case Studies Header">

    <div class="container">
        <div class="case-studies-grid">
            <?php foreach ($caseStudies as $study): ?>
                <div class="case-study-card" onclick="window.location.href='<?php echo htmlspecialchars($study['route']); ?>'" style="cursor: pointer;">
                    <img src="<?php echo htmlspecialchars($study['image']); ?>" 
                         alt="<?php echo htmlspecialchars($study['title']); ?>" 
                         class="card-image">
                    <div class="card-content">
                        <h2 class="card-title"><?php echo htmlspecialchars($study['title']); ?></h2>
                        <span class="card-client"><?php echo htmlspecialchars($study['client']); ?></span>
                        <p class="card-description"><?php echo htmlspecialchars($study['short_description']); ?></p>
                        <span class="read-more">Read Case Study</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Your Agency. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>