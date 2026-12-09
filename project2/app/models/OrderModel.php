<?php

class OrderModel
{
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create($name, $phone, $address, array $cart)
    {
        $this->db->beginTransaction();

        try {
            $order = $this->db->prepare(
                'INSERT INTO orders (name, phone, address) VALUES (?, ?, ?) RETURNING id'
            );
            $order->execute([$name, $phone, $address]);
            $orderId = $order->fetchColumn();
            $order->closeCursor();

            $detail = $this->db->prepare(
                'INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)'
            );
            foreach ($cart as $productId => $item) {
                $detail->execute([$orderId, $productId, $item['quantity'], $item['price']]);
            }

            $this->db->commit();
            return $orderId;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
