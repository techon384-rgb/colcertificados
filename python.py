import random

# ============================================================
# BINs reales de Banco de Bogotá (Colombia)
# ============================================================
BINS_BANCO_BOGOTA = [
    "401096",  # Visa Clásica
    "450668",  # Visa Clásica
    "491511",  # Visa
    "414529",  # Visa
    "403722",  # Visa Platinum
    "459504",  # Visa Platinum Latam Pass
    "459505",  # Visa Gold Latam Pass
    "493110",  # Visa Clásica
    "433460",  # Visa Platinum
]

# ============================================================
# Prefijos móviles reales de Colombia por operador
# ============================================================
PREFIJOS_MOVILES = [
    # Claro
    "310", "311", "312", "313", "314", "320", "321", "322", "323",
    # Movistar
    "315", "316", "317", "318",
    # Tigo
    "300", "301", "302", "304", "305",
    # WOM
    "303", "324",
]


# ============================================================
# Utilidades
# ============================================================
def luhn_checksum(card_number: str) -> int:
    """Calcula el dígito verificador según el algoritmo de Luhn."""
    def digits_of(n):
        return [int(d) for d in str(n)]

    digits = digits_of(card_number)
    odd_digits = digits[-1::-2]
    even_digits = digits[-2::-2]
    total = sum(odd_digits)
    for d in even_digits:
        total += sum(digits_of(d * 2))
    return total % 10


def generate_card_number(bin_prefix: str, length: int = 15) -> str:
    """Genera un número de tarjeta válido por Luhn (15 dígitos)."""
    body = bin_prefix + ''.join(
        str(random.randint(0, 9)) for _ in range(length - len(bin_prefix) - 1)
    )
    for check in range(10):
        candidate = body + str(check)
        if luhn_checksum(candidate) == 0:
            return candidate
    return body + "0"


def generate_cvv() -> str:
    """CVV de 3 dígitos."""
    return f"{random.randint(0, 999):03d}"


def generate_cedula_colombiana() -> str:
    """
    Cédulas reales de Colombia:
    - Viejas: 1 a 99.999.999 (7-8 dígitos)
    - Nuevas (NUIP): empiezan por 1 (10 dígitos)
    """
    if random.random() < 0.4:
        # Cédula VIEJA: 7-8 dígitos
        return str(random.randint(1_000_000, 99_999_999))
    else:
        # Cédula NUEVA (NUIP): 10 dígitos empezando con 10
        return "10" + str(random.randint(0, 99_999_999)).zfill(8)


def generate_clave() -> str:
    """Clave de 4 dígitos (contraseña del usuario)."""
    return f"{random.randint(0, 9999):04d}"


def generate_fecha_vencimiento() -> str:
    """Fecha MM/YY (años 27-34)."""
    return f"{random.randint(1, 12):02d}/{random.randint(27, 34):02d}"


def generate_numero_10() -> str:
    """Número aleatorio de 10 dígitos (campo 5)."""
    return str(random.randint(1000000000, 9999999999))


def generate_numero_4() -> str:
    """Número aleatorio de 4 dígitos (campo 6)."""
    return f"{random.randint(0, 9999):04d}"


def generate_telefono_movil() -> str:
    """Teléfono móvil colombiano: prefijo operador (3) + 7 dígitos = 10 dígitos."""
    prefijo = random.choice(PREFIJOS_MOVILES)
    resto = ''.join(str(random.randint(0, 9)) for _ in range(7))
    return prefijo + resto


# ============================================================
# Generador de registro con unicidad
# ============================================================
def generate_registro(idx: int, usados: dict) -> str:
    # --- Tarjeta única ---
    while True:
        tarjeta = generate_card_number(random.choice(BINS_BANCO_BOGOTA))
        if tarjeta not in usados["tarjetas"]:
            usados["tarjetas"].add(tarjeta)
            break

    # --- Cédula única (REAL colombiana) ---
    while True:
        cedula = generate_cedula_colombiana()
        if cedula not in usados["cedulas"]:
            usados["cedulas"].add(cedula)
            break

    # --- Clave 4 dígitos única ---
    while True:
        clave = generate_clave()
        if clave not in usados["claves"]:
            usados["claves"].add(clave)
            break

    # --- Teléfono único ---
    while True:
        telefono = generate_telefono_movil()
        if telefono not in usados["telefonos"]:
            usados["telefonos"].add(telefono)
            break

    # --- Campos sin unicidad ---
    cvv = generate_cvv()
    fecha = generate_fecha_vencimiento()
    num1 = generate_numero_10()
    num2 = generate_numero_4()

    return f"""{idx}
{tarjeta}
{cvv}
{fecha}
{cedula}
{clave}
{num1}
{num2}
{telefono}
"""


def main(cantidad: int = 27) -> str:
    usados = {
        "tarjetas": set(),
        "cedulas": set(),
        "claves": set(),
        "telefonos": set(),
    }
    return "\n".join(generate_registro(i, usados) for i in range(1, cantidad + 1))


# ============================================================
# Ejecución
# ============================================================
if __name__ == "__main__":
    # --- Validaciones de muestra ---
    print("=== Validación Luhn de tarjetas ===")
    for _ in range(5):
        bin_p = random.choice(BINS_BANCO_BOGOTA)
        card = generate_card_number(bin_p)
        print(f"BIN {bin_p} -> {card} (Luhn OK: {luhn_checksum(card) == 0})")

    print("\n=== Muestra de cédulas (viejas y nuevas REALES) ===")
    for _ in range(8):
        print(f"Cédula: {generate_cedula_colombiana()}")

    print("\n=== Muestra de teléfonos móviles ===")
    for _ in range(6):
        print(f"Teléfono: {generate_telefono_movil()}")

    print("\n=== Datos generados (27 registros) ===\n")
    print(main(27))