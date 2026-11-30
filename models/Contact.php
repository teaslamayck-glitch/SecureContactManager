<?php
/**
 * Contact model
 *
 * All SQL for the contacts table lives here. Every query that
 * touches data uses PDO prepared statements. No HTML here.
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Direct access is not allowed.');
}

class Contact
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Return all contacts (newest first).
     */
    public function getAll(): array
    {
        $sql = 'SELECT id, name, email, phone, created_at
                FROM contacts
                ORDER BY id DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * Return one contact by id, or null if it does not exist.
     */
    public function getById(int $id): ?array
    {
        $sql = 'SELECT id, name, email, phone, created_at
                FROM contacts
                WHERE id = :id';

        $statement = $this->db->prepare($sql);
        $statement->execute(['id' => $id]);

        $contact = $statement->fetch();

        return $contact === false ? null : $contact;
    }

    /**
     * Insert a new contact. $data must contain: name, email, phone.
     * created_at is filled automatically by MySQL.
     */
    public function create(array $data): bool
    {
        $sql = 'INSERT INTO contacts (name, email, phone)
                VALUES (:name, :email, :phone)';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);
    }

    /**
     * Update an existing contact. Only name, email and phone are
     * updated; created_at can never be changed by the user.
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE contacts
                SET name = :name, email = :email, phone = :phone
                WHERE id = :id';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'id'    => $id,
        ]);
    }

    /**
     * Delete a contact by id.
     */
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM contacts WHERE id = :id';

        $statement = $this->db->prepare($sql);

        return $statement->execute(['id' => $id]);
    }
}
