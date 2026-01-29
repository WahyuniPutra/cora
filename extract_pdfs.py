import os
from pypdf import PdfReader

# Absolute path to ensure we know where it goes
base_dir = r"C:\laragon\www\skripsi-project"
files = [
    "Empathy models and software engineering —A preliminary analysis.pdf",
    "Generating Proto-Personas through Prompt Engineering.pdf",
    "LessonsLearnedfromPersonaUsageinREPracticecamera-ready_watermark.pdf",
    "On the contributions of non-technical stakeholders to describing UX requirements by applying proto-persona.pdf"
]

output_file = os.path.join(base_dir, "journal_analysis.txt")
print(f"Writing to {output_file}")

with open(output_file, "w", encoding="utf-8") as f:
    for file_name in files:
        full_path = os.path.join(base_dir, file_name)
        if os.path.exists(full_path):
            print(f"Processing {file_name}...")
            f.write(f"\n\n--- START OF {file_name} ---\n\n")
            try:
                reader = PdfReader(full_path)
                full_text = ""
                # Limit to first 5 pages and last 3 pages to save space/time but get key info
                num_pages = len(reader.pages)
                
                pages_to_read = list(range(min(5, num_pages))) 
                if num_pages > 8:
                    pages_to_read.extend(range(num_pages-3, num_pages))
                else:
                    pages_to_read = range(num_pages)

                for i in pages_to_read:
                    try:
                        text = reader.pages[i].extract_text()
                        f.write(f"\n--- Page {i+1} ---\n")
                        f.write(text + "\n")
                    except Exception as e:
                        f.write(f"[Error reading page {i+1}: {e}]\n")
                
            except Exception as e:
                f.write(f"Error reading PDF {file_name}: {str(e)}\n")
                print(f"Error reading {file_name}: {e}")
            f.write(f"\n\n--- END OF {file_name} ---\n\n")
        else:
            f.write(f"File not found: {full_path}\n")
            print(f"File not found: {full_path}")

print(f"Extraction complete. Saved to {output_file}")
