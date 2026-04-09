<?php
require_once __DIR__ . '/../database/config.php';

class Task extends Connexion implements JsonSerializable {

    private ?int $id_task = null;
    private string $title_task;
    private ?int $id_contact;
    private int $id_user;
    private string $statut_task;
    private string $due_date;
    private string $descriptionT;
    private string $type_task;
    private string $priority_task;
    private ?string $date_creationT = null;
    private ?string $date_modificationT = null;

    public function __construct(
        string $title_task = "",
        int $id_contact = null,
        int $id_user = 0,
        string $statut_task = "",
        string $due_date = "",
        string $descriptionT = "",
        string $type_task = "",
        string $priority_task = ""
    ) {
        parent::__construct();
        $this->title_task = $title_task;
        $this->id_contact = $id_contact;
        $this->id_user = $id_user;
        $this->statut_task = $statut_task;
        $this->due_date = $due_date;
        $this->descriptionT = $descriptionT;
        $this->type_task = $type_task;
        $this->priority_task = $priority_task;
    }

    // ================= CRUD OPERATIONS =================

    public function create(): bool {
        $sql = "INSERT INTO task (title_task, id_contact, id_user, statut_task, due_date, descriptionT, type_task, priority_task, date_creationT) VALUES (:title_task, :id_contact, :id_user, :statut_task, :due_date, :descriptionT, :type_task, :priority_task, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':title_task', $this->title_task);
        $stmt->bindParam(':id_contact', $this->id_contact, PDO::PARAM_INT);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':statut_task', $this->statut_task);
        $stmt->bindParam(':due_date', $this->due_date);
        $stmt->bindParam(':descriptionT', $this->descriptionT);
        $stmt->bindParam(':type_task', $this->type_task);
        $stmt->bindParam(':priority_task', $this->priority_task);

        if ($stmt->execute()) {
            $this->id_task = (int)$this->pdo->lastInsertId();
            return true;
        }
        return false;
    }

    public static function getAll(): array {
        $instance = new self();
        $sql = "SELECT * FROM task";
        $stmt = $instance->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Task');
    }

    public static function getByContactId(int $contactId): array {
        $instance = new self();
        $sql = "SELECT * FROM task WHERE id_contact = :contactId";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':contactId', $contactId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById(int $id): ?Task {
        $instance = new self();
        $sql = "SELECT * FROM task WHERE id_task = :id";
        $stmt = $instance->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Task');
        $task = $stmt->fetch();
        return $task ?: null;
    }

    public function update(): bool {
        $sql = "UPDATE task SET title_task = :title_task, id_contact = :id_contact, id_user = :id_user, statut_task = :statut_task, due_date = :due_date, descriptionT = :descriptionT, type_task = :type_task, priority_task = :priority_task, date_modificationT = NOW() WHERE id_task = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':title_task', $this->title_task);
        $stmt->bindParam(':id_contact', $this->id_contact, PDO::PARAM_INT);
        $stmt->bindParam(':id_user', $this->id_user, PDO::PARAM_INT);
        $stmt->bindParam(':statut_task', $this->statut_task);
        $stmt->bindParam(':due_date', $this->due_date);
        $stmt->bindParam(':descriptionT', $this->descriptionT);
        $stmt->bindParam(':type_task', $this->type_task);
        $stmt->bindParam(':priority_task', $this->priority_task);
        $stmt->bindParam(':id', $this->id_task, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(): bool {
        $sql = "DELETE FROM task WHERE id_task = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $this->id_task, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // ================= JSON SERIALIZATION =================

    public function jsonSerialize(): mixed {
        return [
            'id_task' => $this->id_task,
            'title_task' => $this->title_task,
            'id_contact' => $this->id_contact,
            'id_user' => $this->id_user,
            'statut_task' => $this->statut_task,
            'due_date' => $this->due_date,
            'descriptionT' => $this->descriptionT,
            'type_task' => $this->type_task,
            'priority_task' => $this->priority_task,
            'date_creationT' => $this->date_creationT,
            'date_modificationT' => $this->date_modificationT
        ];
    }

    // ================= GETTERS =================

    public function getIdTask(): ?int {
        return $this->id_task;
    }

    public function getTitleTask(): string {
        return $this->title_task;
    }

    public function getIdContact(): int {
        return $this->id_contact;
    }

    public function getIdUser(): int {
        return $this->id_user;
    }

    public function getStatutTask(): string {
        return $this->statut_task;
    }

    public function getDueDate(): string {
        return $this->due_date;
    }

    public function getDescriptionT(): string {
        return $this->descriptionT;
    }

    public function getTypeTask(): string {
        return $this->type_task;
    }

    public function getPriorityTask(): string {
        return $this->priority_task;
    }

    public function getDateCreationT(): ?string {
        return $this->date_creationT;
    }

    // ================= SETTERS =================

    public function setTitleTask(string $title_task): void {
        $this->title_task = $title_task;
    }

    public function setIdContact(int $id_contact): void {
        $this->id_contact = $id_contact;
    }

    public function setIdUser(int $id_user): void {
        $this->id_user = $id_user;
    }

    public function setStatutTask(string $statut_task): void {
        $this->statut_task = $statut_task;
    }

    public function setDueDate(string $due_date): void {
        $this->due_date = $due_date;
    }

    public function setDescriptionT(string $descriptionT): void {
        $this->descriptionT = $descriptionT;
    }

    public function setTypeTask(string $type_task): void {
        $this->type_task = $type_task;
    }

    public function setPriorityTask(string $priority_task): void {
        $this->priority_task = $priority_task;
    }
}
