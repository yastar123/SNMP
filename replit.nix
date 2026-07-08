{pkgs}: {
  deps = [
    pkgs.net-snmp
    pkgs.php82Extensions.snmp
    pkgs.strongswan
    pkgs.xl2tpd
    pkgs.mysql80
    pkgs.unzip
  ];
}
