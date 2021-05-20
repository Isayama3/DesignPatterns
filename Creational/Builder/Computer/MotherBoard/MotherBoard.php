<?php
namespace creational\Builder\Computer\MotherBoard;



 use creational\Builder\Computer\MotherBoard\MainParts\CPU;
 use creational\Builder\Computer\MotherBoard\MainParts\Disk;
 use creational\Builder\Computer\MotherBoard\MainParts\GPU;
 use creational\Builder\Computer\MotherBoard\MainParts\NetworkCard;
 use creational\Builder\Computer\MotherBoard\MainParts\RAM;
 use creational\Builder\Computer\MotherBoard\MainParts\Sockets;

class MotherBoard
{
    private CPU $cpu;
    private RAM $ram;
    private Disk $disk;
    private GPU $gpu;
    private NetworkCard $networkCard;
    private Sockets $sockets;

    /**
     * MotherBoard constructor.
     * @param CPU $cpu
     * @param RAM $ram
     * @param Disk $disk
     * @param GPU $gpu
     * @param NetworkCard $networkCard
     * @param Sockets $sockets
     */
    public function __construct(CPU $cpu, RAM $ram, Disk $disk, GPU $gpu, NetworkCard $networkCard, Sockets $sockets)
    {
        $this->cpu = $cpu;
        $this->ram = $ram;
        $this->disk = $disk;
        $this->gpu = $gpu;
        $this->networkCard = $networkCard;
        $this->sockets = $sockets;
    }

    /**
     * @return CPU
     */
    public function getCpu(): CPU
    {
        return $this->cpu;
    }

    /**
     * @return RAM
     */
    public function getRam(): RAM
    {
        return $this->ram;
    }

    /**
     * @return Disk
     */
    public function getDisk(): Disk
    {
        return $this->disk;
    }

    /**
     * @return GPU
     */
    public function getGpu(): GPU
    {
        return $this->gpu;
    }

    /**
     * @return NetworkCard
     */
    public function getNetworkCard(): NetworkCard
    {
        return $this->networkCard;
    }

    /**
     * @return Sockets
     */
    public function getSockets(): Sockets
    {
        return $this->sockets;
    }




}