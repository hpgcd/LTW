<?php
declare(strict_types=1);
if (PHP_SAPI!=='cli') { http_response_code(403);exit; }
$config=require __DIR__.'/../config/app.php';date_default_timezone_set($config['timezone']);$c=$config['database'];
try {
    $pdo=new PDO("mysql:host={$c['host']};port={$c['port']};charset=utf8mb4",$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $name=$c['name'];if(!preg_match('/^[a-zA-Z0-9_]+$/',$name))throw new RuntimeException('Invalid database name.');
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE $name");$pdo->exec(file_get_contents(__DIR__.'/../database/schema.sql'));
    if((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()>0){echo "Database exists. Existing data preserved; seed skipped.\n";exit;}
    foreach(['users','vehicles','violation_types','violations','violation_evidence'] as $table) if((int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn()>0)throw new RuntimeException('Database has existing records. Automatic seeding stopped.');
    $pdo->beginTransaction();
    $stmt=$pdo->prepare('INSERT INTO users(username,password_hash,full_name,role,is_active) VALUES (?,?,?,?,1)');
    $stmt->execute(['admin',password_hash('Admin@123456',PASSWORD_DEFAULT),'Quản trị hệ thống','admin']);
    $stmt->execute(['quanly',password_hash('Admin@123456',PASSWORD_DEFAULT),'Ban quản lý hồ sơ','admin']);
    $vehicles=[['30A12345','car','Toyota','Trắng'],['59B167890','motorcycle','Honda','Đen'],['51H67890','car','Ford','Xanh'],['29C34567','car','Hyundai','Bạc'],['43A45678','car','Mazda','Đỏ'],['29B123456','motorcycle','Yamaha','Trắng'],['60A56789','car','Kia','Xám'],['36B198765','motorcycle','Honda','Đỏ'],['15A23456','car','VinFast','Trắng'],['92A34567','car','Suzuki','Xanh'],['65B145678','motorcycle','SYM','Đen'],['88M112345','other','Xe điện','Trắng']];
    $stmt=$pdo->prepare('INSERT INTO vehicles(license_plate,vehicle_type,brand,color) VALUES (?,?,?,?)');foreach($vehicles as $row)$stmt->execute($row);
    $types=[
        ['VP001','Không chấp hành tín hiệu đèn giao thông','Tình huống minh họa: phương tiện đi qua giao lộ khi tín hiệu không cho phép.',800000],
        ['VP002','Dừng, đỗ không đúng vị trí','Tình huống minh họa: phương tiện dừng hoặc đỗ tại vị trí có biển cấm.',400000],
        ['VP003','Đi không đúng làn đường','Tình huống minh họa: phương tiện di chuyển sai làn đường quy định.',600000],
        ['VP004','Vượt quá tốc độ quy định','Tình huống minh họa về vi phạm tốc độ. Mức tiền chỉ là dữ liệu mẫu.',1000000],
        ['VP005','Không đội mũ bảo hiểm','Tình huống minh họa với phương tiện xe máy, xe điện.',300000],
        ['VP006','Đi ngược chiều','Tình huống minh họa: phương tiện di chuyển ngược chiều tuyến đường.',1200000]];
    $stmt=$pdo->prepare('INSERT INTO violation_types(code,name,description,reference_fine) VALUES (?,?,?,?)');foreach($types as $row)$stmt->execute($row);
    $places=['Giao lộ Nguyễn Trãi – Khuất Duy Tiến, Hà Nội','Đường Điện Biên Phủ, TP. Hồ Chí Minh','Đường Võ Nguyên Giáp, Đà Nẵng','Đường Nguyễn Văn Linh, TP. Hồ Chí Minh','Ngã tư Kim Mã – Liễu Giai, Hà Nội','Đường Lê Duẩn, Đà Nẵng'];
    $stmt=$pdo->prepare('INSERT INTO violations(vehicle_id,violation_type_id,created_by,occurred_at,location,latitude,longitude,fine_amount,status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)');
    for($i=0;$i<42;$i++){
        $vehicle=$i%10+1;$type=$i%6;if($type===4 && $vehicles[$vehicle-1][1]==='car')$type=1;
        $at=(new DateTimeImmutable('today'))->modify('-'.($i*4+1).' days')->setTime(8+($i%9),($i*7)%60);
        $stmt->execute([$vehicle,$type+1,($i%2)+1,$at->format('Y-m-d H:i:s'),$places[$i%6],null,null,$types[$type][3],$i%3===0?'processed':'pending',$at->modify('+2 hours')->format('Y-m-d H:i:s')]);
    }
    $evi=$pdo->prepare('INSERT INTO violation_evidence(violation_id,file_path,uploaded_at) VALUES (?,?,?)');
    for($i=1;$i<=8;$i++){
        $license=$vehicles[($i-1)%10][0];$filename='demo-evidence-'.$i.'.svg';
        $svg='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 540"><rect width="900" height="540" fill="#dce5eb"/><rect x="0" y="160" width="900" height="260" fill="#5f6f7d"/><rect x="340" width="230" height="540" fill="#5f6f7d"/><path d="M0 290H330M580 290H900M455 0V150M455 430V540" stroke="#f2e4a3" stroke-width="5" stroke-dasharray="25 18"/><path d="M250 172V410M650 172V410" stroke="white" stroke-width="10" stroke-dasharray="17 12"/><rect x="380" y="245" width="145" height="90" rx="18" fill="#b92d3b"/><rect x="412" y="256" width="80" height="32" rx="7" fill="#ccdce7"/><rect x="385" y="310" width="135" height="22" rx="4" fill="#fff"/><text x="452" y="326" text-anchor="middle" font-family="sans-serif" font-size="16" fill="#1b2c42">'.$license.'</text><rect x="20" y="20" width="390" height="60" rx="8" fill="#172d43"/><text x="40" y="46" font-family="sans-serif" font-size="15" fill="#fff">ANH MINH HOA - HO SO #'.$i.'</text><text x="40" y="66" font-family="sans-serif" font-size="11" fill="#aebdcb">DU LIEU MO PHONG PHUC VU HOC TAP</text><rect x="610" y="455" width="260" height="55" rx="8" fill="#fff"/><text x="740" y="488" text-anchor="middle" font-family="sans-serif" font-size="22" fill="#172d43">'.$license.'</text></svg>';
        file_put_contents(__DIR__.'/../public/uploads/'.$filename,$svg);$evi->execute([$i,$filename,date('Y-m-d H:i:s')]);
    }
    $pdo->commit();echo "Installed bt3_final_traffic: 5 tables, 2 admins, 12 vehicles, 6 types, 42 records, 8 example images.\nDemo login: admin / Admin@123456\n";
} catch(Throwable $e) {if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();fwrite(STDERR,"Install failed: ".$e->getMessage()."\n");exit(1);}
