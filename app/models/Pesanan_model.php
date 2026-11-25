<?php
class Pesanan_model {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function createOrder($orderData, $items) {
        try {
            // Start transaction manually since PDO persistence is on
            $this->db->query("START TRANSACTION");
            $this->db->execute();

            $queryOrder = "INSERT INTO orders 
                           (user_id, invoice, total, nama_penerima, alamat_penerima, telepon_penerima, kota, kode_pos, metode_pembayaran, status_pembayaran, status_pesanan, affiliate_id, commission_amount) 
                           VALUES (:user_id, :invoice, :total, :nama_penerima, :alamat_penerima, :telepon_penerima, :kota, :kode_pos, :metode_pembayaran, :status_pembayaran, 'Diproses', :affiliate_id, :commission_amount)";
            
            $this->db->query($queryOrder);
            $this->db->bind(':user_id', $orderData['user_id']);
            $this->db->bind(':invoice', $orderData['invoice']);
            $this->db->bind(':total', $orderData['total']);
            $this->db->bind(':nama_penerima', $orderData['nama_penerima']);
            $this->db->bind(':alamat_penerima', $orderData['alamat_penerima']);
            $this->db->bind(':telepon_penerima', $orderData['telepon_penerima']);
            $this->db->bind(':kota', $orderData['kota']);
            $this->db->bind(':kode_pos', $orderData['kode_pos']);
            $this->db->bind(':metode_pembayaran', $orderData['metode_pembayaran']);
            $this->db->bind(':status_pembayaran', $orderData['status_pembayaran']);
            
            $aff_id = isset($orderData['affiliate_id']) ? $orderData['affiliate_id'] : null;
            $comm = isset($orderData['commission_amount']) ? $orderData['commission_amount'] : 0;
            $this->db->bind(':affiliate_id', $aff_id);
            $this->db->bind(':commission_amount', $comm);
            
            $this->db->execute();

            $orderId = $this->db->lastInsertId();

            $queryItem = "INSERT INTO order_items (order_id, book_id, qty, harga) VALUES (:order_id, :book_id, :qty, :harga)";
            foreach ($items as $item) {
                $this->db->query($queryItem);
                $this->db->bind(':order_id', $orderId);
                $this->db->bind(':book_id', $item['book_id']);
                $this->db->bind(':qty', $item['qty']);
                $this->db->bind(':harga', $item['harga']);
                $this->db->execute();

                // Cek apakah buku PO atau bukan
                $this->db->query("SELECT is_preorder FROM books WHERE id = :book_id");
                $this->db->bind(':book_id', $item['book_id']);
                $bookRow = $this->db->single();
                
                if ($bookRow && $bookRow['is_preorder'] == 1) {
                    // Update preorder_current
                    $this->db->query("UPDATE books SET preorder_current = preorder_current + :qty WHERE id = :book_id");
                    $this->db->bind(':qty', $item['qty']);
                    $this->db->bind(':book_id', $item['book_id']);
                    $this->db->execute();
                } else {
                    // Update book stock normal
                    $this->db->query("UPDATE books SET stok = stok - :qty WHERE id = :book_id");
                    $this->db->bind(':qty', $item['qty']);
                    $this->db->bind(':book_id', $item['book_id']);
                    $this->db->execute();
                }
            }

            $this->db->query("COMMIT");
            $this->db->execute();

            // Beri saldo komisi ke affiliate jika ada
            if (isset($orderData['affiliate_id']) && $orderData['affiliate_id'] > 0 && isset($orderData['commission_amount']) && $orderData['commission_amount'] > 0) {
                // Dalam sistem asli, komisi diberikan jika status_pembayaran 'Sudah Bayar'. 
                // Demi kemudahan simulasi, kita masukkan ke saldo segera (atau bisa ditahan sebagai pending).
                $this->db->query("UPDATE users SET affiliate_balance = affiliate_balance + :comm WHERE id = :aff_id");
                $this->db->bind(':comm', $orderData['commission_amount']);
                $this->db->bind(':aff_id', $orderData['affiliate_id']);
                $this->db->execute();
            }

            return $orderId;
        } catch (Exception $e) {
            $this->db->query("ROLLBACK");
            $this->db->execute();
            return false;
        }
    }

    public function getOrdersByUserId($userId) {
        $this->db->query("SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC");
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    public function getOrderByInvoice($invoice) {
        $this->db->query("SELECT * FROM orders WHERE invoice = :invoice");
        $this->db->bind(':invoice', $invoice);
        $order = $this->db->single();

        if ($order) {
            $this->db->query("SELECT oi.*, b.judul, b.gambar FROM order_items oi JOIN books b ON oi.book_id = b.id WHERE oi.order_id = :order_id");
            $this->db->bind(':order_id', $order['id']);
            $order['items'] = $this->db->resultSet();
        }

        return $order;
    }

    public function confirmPayment($id) {
        $this->db->query("UPDATE orders SET status_pembayaran = 'Sudah Bayar', status_pesanan = 'Diproses' WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function updatePaymentProof($id, $fileName) {
        $this->db->query("UPDATE orders SET payment_proof = :payment_proof, status_pembayaran = 'Menunggu Konfirmasi' WHERE id = :id");
        $this->db->bind(':payment_proof', $fileName);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function hasUserPurchasedBook($userId, $bookId) {
        $this->db->query("SELECT o.id FROM orders o 
                          JOIN order_items oi ON o.id = oi.order_id 
                          WHERE o.user_id = :user_id 
                          AND oi.book_id = :book_id 
                          AND o.status_pembayaran = 'Sudah Bayar' 
                          LIMIT 1");
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':book_id', $bookId);
        return $this->db->single() ? true : false;
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================

    public function getAllOrders() {
        $this->db->query("SELECT * FROM orders ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function getTotalPendapatan() {
        $this->db->query("SELECT SUM(total) as total_pendapatan FROM orders WHERE status_pembayaran = 'Sudah Bayar'");
        $row = $this->db->single();
        return $row['total_pendapatan'] ?? 0;
    }

    public function getOrderById($id) {
        $this->db->query("SELECT * FROM orders WHERE id = :id");
        $this->db->bind(':id', $id);
        $order = $this->db->single();

        if ($order) {
            $this->db->query("SELECT oi.*, b.judul, b.gambar FROM order_items oi JOIN books b ON oi.book_id = b.id WHERE oi.order_id = :order_id");
            $this->db->bind(':order_id', $order['id']);
            $order['items'] = $this->db->resultSet();
        }

        return $order;
    }

    public function getLaporanPenjualan($startDate, $endDate) {
        $this->db->query("
            SELECT o.*, u.nama as pembeli 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.status_pembayaran = 'Sudah Bayar' 
            AND DATE(o.created_at) BETWEEN :start_date AND :end_date
            ORDER BY o.created_at ASC
        ");
        $this->db->bind(':start_date', $startDate);
        $this->db->bind(':end_date', $endDate);
        return $this->db->resultSet();
    }

    public function getStatistikLaporan($startDate, $endDate) {
        $this->db->query("
            SELECT 
                SUM(total) as total_pendapatan,
                COUNT(id) as total_pesanan,
                AVG(total) as rata_rata
            FROM orders 
            WHERE status_pembayaran = 'Sudah Bayar' 
            AND DATE(created_at) BETWEEN :start_date AND :end_date
        ");
        $this->db->bind(':start_date', $startDate);
        $this->db->bind(':end_date', $endDate);
        return $this->db->single();
    }
    public function updateOrderStatus($id, $status_pembayaran, $status_pesanan, $resi_pengiriman = null) {
        // Cek status sebelumnya
        $this->db->query("SELECT status_pesanan FROM orders WHERE id = :id");
        $this->db->bind(':id', $id);
        $old_status = $this->db->single();
        
        if ($resi_pengiriman !== null) {
            $this->db->query("UPDATE orders SET status_pembayaran = :status_pembayaran, status_pesanan = :status_pesanan, resi_pengiriman = :resi_pengiriman WHERE id = :id");
            $this->db->bind(':resi_pengiriman', $resi_pengiriman);
        } else {
            $this->db->query("UPDATE orders SET status_pembayaran = :status_pembayaran, status_pesanan = :status_pesanan WHERE id = :id");
        }
        $this->db->bind(':status_pembayaran', $status_pembayaran);
        $this->db->bind(':status_pesanan', $status_pesanan);
        $this->db->bind(':id', $id);
        $result = $this->db->execute();
        
        // Trigger royalty if changed to Selesai
        if ($old_status && $old_status['status_pesanan'] !== 'Selesai' && $status_pesanan === 'Selesai') {
            require_once 'app/models/Royalty_model.php';
            $royaltyModel = new Royalty_model();
            
            $this->db->query("SELECT book_id, qty, harga FROM order_items WHERE order_id = :order_id");
            $this->db->bind(':order_id', $id);
            $items = $this->db->resultSet();
            
            foreach($items as $item) {
                $royaltyModel->addRoyalty($item['book_id'], $item['qty'], $item['harga']);
            }
        }
        
        return $result;
    }

    public function deleteOrder($id) {
        // Cascade delete should ideally be handled by foreign keys in DB.
        // If not, we manually delete order_items first.
        $this->db->query("DELETE FROM order_items WHERE order_id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();

        $this->db->query("DELETE FROM orders WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function hasUserReceivedBook($userId, $bookId) {
        $this->db->query("
            SELECT o.id 
            FROM orders o 
            JOIN order_items oi ON o.id = oi.order_id 
            WHERE o.user_id = :user_id 
            AND oi.book_id = :book_id 
            AND o.status_pesanan = 'Selesai'
        ");
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':book_id', $bookId);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }
}
