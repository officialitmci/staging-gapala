<?php

namespace App\Session;

use Illuminate\Contracts\Session\Session;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Session\DatabaseSessionHandler;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DatabaseSessionHandlerWithTimestamps extends DatabaseSessionHandler
{
    /**
     * Create a new database session handler instance.
     *
     * @param  \Illuminate\Database\ConnectionInterface  $connection
     * @param  string  $table
     * @param  int  $minutes
     * @param  mixed|null  $ownerId
     * @return void
     */
    public function __construct(
        ConnectionInterface $connection,
        $table,
        $minutes,
        $ownerId = null,
    ) {
        parent::__construct($connection, $table, $minutes, $ownerId);
    }

    /**
     * {@inheritdoc}
     */
    protected function getDefaultPayload($data)
    {
        $payload = parent::getDefaultPayload($data);

        // Add additional fields for session tracking
        $payload["user_id"] = $this->getUserId();
        $payload["ip_address"] = request()->ip();
        $payload["user_agent"] = request()->userAgent();

        return $payload;
    }

    /**
     * Get the current user ID
     *
     * @return int|null
     */
    protected function getUserId()
    {
        return Auth::check() ? Auth::id() : null;
    }

    /**
     * {@inheritdoc}
     */
    public function write($sessionId, $data): bool
    {
        $payload = $this->getDefaultPayload($data);

        // Check if session already exists
        $exists = $this->connection
            ->table($this->table)
            ->where("id", $sessionId)
            ->exists();

        if ($exists) {
            // Update existing session
            $this->connection
                ->table($this->table)
                ->where("id", $sessionId)
                ->update([
                    "payload" => $payload["payload"],
                    "last_activity" => $payload["last_activity"],
                    "user_id" => $payload["user_id"],
                    "ip_address" => $payload["ip_address"],
                    "user_agent" => $payload["user_agent"],
                    "updated_at" => Carbon::now(),
                ]);
        } else {
            // Insert new session with created_at
            $this->connection->table($this->table)->insert([
                "id" => $sessionId,
                "payload" => $payload["payload"],
                "last_activity" => $payload["last_activity"],
                "user_id" => $payload["user_id"],
                "ip_address" => $payload["ip_address"],
                "user_agent" => $payload["user_agent"],
                "created_at" => Carbon::now(),
                "updated_at" => Carbon::now(),
            ]);
        }

        return $this->exists = true;
    }
}
