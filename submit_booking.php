<?php
header('Content-Type: application/json');
include_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data) {
        throw new Exception('Invalid JSON input');
    }

    // Generate Reservation ID
    $reservationId = "RSV-" . strtoupper(substr(uniqid(), -5));

    // Mock Crypto Data (simplified logic from before)
    $cryptoAmount = null;
    $walletAddress = null;
    if (in_array($data['paymentMethod'], ['bitcoin', 'ethereum', 'binance'])) {
        $cleanPrice = (float)str_replace([',', '.'], '', $data['price']);
        if ($data['paymentMethod'] === 'bitcoin') {
            $cryptoAmount = number_format($cleanPrice / 1500000000, 8) . " BTC";
            $walletAddress = "bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh";
        } elseif ($data['paymentMethod'] === 'ethereum') {
            $cryptoAmount = number_format($cleanPrice / 35000000, 6) . " ETH";
            $walletAddress = "0x742d35Cc6634C0532925a3b844Bc454e4438f44e";
        } elseif ($data['paymentMethod'] === 'binance') {
            $cryptoAmount = number_format($cleanPrice / 5000000, 4) . " BNB";
            $walletAddress = "bnb136ns6lfw4zs5hg4n85vd9";
        }
    }

    // Insert into DB
    $query = "INSERT INTO reservations (
                reservation_code, customer_name, customer_phone, customer_email,
                vehicle_brand, vehicle_model, vehicle_year, license_plate,
                service_type, service_price, schedule_date, schedule_time,
                payment_method, crypto_amount, wallet_address, notes
              ) VALUES (
                :code, :name, :phone, :email,
                :brand, :model, :year, :plate,
                :svc_type, :svc_price, :date, :time,
                :pay_method, :crypto, :wallet, :notes
              )";

    $stmt = $db->prepare($query);

    // Bind parameters
    $stmt->bindParam(':code', $reservationId);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':brand', $data['carBrand']);
    $stmt->bindParam(':model', $data['carModel']);
    $stmt->bindParam(':year', $data['carYear']);
    $stmt->bindParam(':plate', $data['licensePlate']);
    
    // Service details
    $serviceName = $data['serviceName'];
    $servicePrice = (float)str_replace([',', '.'], '', $data['price']);
    $stmt->bindParam(':svc_type', $serviceName);
    $stmt->bindParam(':svc_price', $servicePrice);
    
    $stmt->bindParam(':date', $data['date']);
    $stmt->bindParam(':time', $data['time']);
    $stmt->bindParam(':pay_method', $data['paymentMethod']);
    $stmt->bindParam(':crypto', $cryptoAmount);
    $stmt->bindParam(':wallet', $walletAddress);
    $stmt->bindParam(':notes', $data['notes']);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'reservationId' => $reservationId]);
    } else {
        throw new Exception('Database insert failed');
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
