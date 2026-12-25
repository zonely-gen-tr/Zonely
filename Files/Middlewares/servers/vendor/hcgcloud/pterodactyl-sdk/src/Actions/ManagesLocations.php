<?php

namespace HCGCloud\Pterodactyl\Actions;

use HCGCloud\Pterodactyl\Resources\Location;

trait ManagesLocations
{
    /**
     * Get a collection of locations.
     *
     * @param int $page
     *
     * @return array
     */
    public function locations(int $page = 1)
    {
        return $this->get('/Files/Api/application/locations?page='.$page);
    }

    /**
     * Get a location instance.
     *
     * @param int   $locationId
     * @param array $includes
     *
     * @return Location
     */
    public function location(int $locationId, array $includes = [])
    {
        return $this->get("'/Files/Api/application/locations/$locationId".$this->include($includes));
    }

    /**
     * Create a new location.
     *
     * @param array $data
     *
     * @return Location
     */
    public function createLocation(array $data)
    {
        return $this->post('/Files/Api/application/locations', $data);
    }

    /**
     * Update a specified location.
     *
     * @param int   $locationId
     * @param array $data
     *
     * @return Location
     */
    public function updateLocation(int $locationId, array $data)
    {
        return $this->patch("'/Files/Api/application/locations/$locationId", $data);
    }

    /**
     * Delete the given location.
     *
     * @param int $locationId
     *
     * @return void
     */
    public function deleteLocation(int $locationId)
    {
        return $this->delete("'/Files/Api/application/locations/$locationId");
    }
}
