import sys, json

input_file = sys.argv[1]
output_file = sys.argv[2]

try:
    with open(input_file) as f:
        data = json.load(f)

    data_values = data['data']
    bobot = data['bobot']
    atribut = data['atribut']

    max_vals = [max(col) for col in zip(*data_values)]
    min_vals = [min(col) for col in zip(*data_values)]

    result = []
    for row in data_values:
        score = 0
        for i, val in enumerate(row):
            if atribut[i] == 'benefit':
                norm = val / max_vals[i] if max_vals[i] != 0 else 0
            else:
                norm = min_vals[i] / val if val != 0 else 0
            score += norm * bobot[i]
        result.append(round(score, 4))

    with open(output_file, 'w') as f:
        json.dump(result, f)

except Exception as e:
    print(f"ERROR: {e}")
    sys.exit(1)
