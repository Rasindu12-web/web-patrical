<?php
namespace models;

class Settings {
    public static function get(): array {
        $st = DB->query("SELECT * FROM settings WHERE id=1 LIMIT 1");
        $r = $st->fetch();
        if (!$r) {
            return ['site_name'=>APP_NAME_DEFAULT,'hotline'=>'','delivery_fee'=>0];
        }
        return $r;
    }

    public static function save(array $data): void {
        $sql="INSERT INTO settings (id,site_name,hotline,delivery_fee,bank_name,bank_account_name,bank_account_number,bank_branch,facebook,instagram,whatsapp,updated_at)
              VALUES (1,?,?,?,?,?,?,?,?,?,?,NOW())
              ON DUPLICATE KEY UPDATE
                site_name=VALUES(site_name),
                hotline=VALUES(hotline),
                delivery_fee=VALUES(delivery_fee),
                bank_name=VALUES(bank_name),
                bank_account_name=VALUES(bank_account_name),
                bank_account_number=VALUES(bank_account_number),
                bank_branch=VALUES(bank_branch),
                facebook=VALUES(facebook),
                instagram=VALUES(instagram),
                whatsapp=VALUES(whatsapp),
                updated_at=NOW()";
        $st = DB->prepare($sql);
        $st->execute([
            $data['site_name'],
            $data['hotline'] ?: null,
            $data['delivery_fee'],
            $data['bank_name'] ?: null,
            $data['bank_account_name'] ?: null,
            $data['bank_account_number'] ?: null,
            $data['bank_branch'] ?: null,
            $data['facebook'] ?: null,
            $data['instagram'] ?: null,
            $data['whatsapp'] ?: null,
        ]);
    }
}
