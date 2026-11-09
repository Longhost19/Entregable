CREATE TABLE IF NOT EXISTS `caja` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fecha` DATE NOT NULL,
  `concepto` VARCHAR(120) NOT NULL,
  `tipo` ENUM('ingreso', 'egreso') NOT NULL,
  `monto` DECIMAL(12,2) NOT NULL,
  `responsable` VARCHAR(80) NOT NULL,
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `caja` (`fecha`, `concepto`, `tipo`, `monto`, `responsable`, `estado`) VALUES
('2026-11-01', 'Pago de préstamo cliente #1', 'ingreso', 1500.00, 'Admin', 1),
('2026-11-01', 'Compra de papelería', 'egreso', 45.50, 'Admin', 1),
('2026-11-02', 'Cobro de cuota mensual #4', 'ingreso', 800.00, 'Admin', 1),
('2026-11-02', 'Servicio de energía', 'egreso', 120.00, 'Admin', 1),
('2026-11-03', 'Abono a capital cliente #3', 'ingreso', 2000.00, 'Admin', 1),
('2026-11-03', 'Mantenimiento de equipo', 'egreso', 150.00, 'Admin', 1),
('2026-11-04', 'Intereses préstamo #12', 'ingreso', 350.00, 'Admin', 1),
('2026-11-04', 'Pago de internet', 'egreso', 60.00, 'Admin', 1),
('2026-11-05', 'Cancelación total préstamo #8', 'ingreso', 4500.00, 'Admin', 1),
('2026-11-05', 'Artículos de limpieza', 'egreso', 35.00, 'Admin', 1),
('2026-11-05', 'Cobro de mora cliente #2', 'ingreso', 100.00, 'Admin', 1),
('2026-11-05', 'Transporte y envíos', 'egreso', 25.00, 'Admin', 1);