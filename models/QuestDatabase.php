<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class QuestDatabase
{
    public static function executeQuery(string $sql): array
    {
        $pdo = Database::getConnection();
        
        // Basic safety check: only allow SELECT queries for the quest
        $upperSql = strtoupper(trim($sql));
        if (strpos($upperSql, 'SELECT') !== 0) {
            return [
                'success' => false,
                'error' => 'Hanya perintah SELECT yang diperbolehkan untuk misi ini.'
            ];
        }

        try {
            $stmt = $pdo->query($sql);
            
            if (!$stmt) {
                return [
                    'success' => false,
                    'error' => 'Gagal mengeksekusi query.'
                ];
            }

            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $columns = [];
            
            if (count($rows) > 0) {
                $columns = array_keys($rows[0]);
            } else {
                // If no rows, try to get column meta
                for ($i = 0; $i < $stmt->columnCount(); $i++) {
                    $meta = $stmt->getColumnMeta($i);
                    $columns[] = $meta['name'];
                }
            }

            return [
                'success' => true,
                'columns' => $columns,
                'rows' => $rows,
                'rowCount' => count($rows)
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
